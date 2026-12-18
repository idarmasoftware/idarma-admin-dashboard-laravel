<?php

namespace App\Http\Controllers\Ajax;

use App\Http\Controllers\Controller;
use App\Http\Requests\User\StoreUserRequest;
use App\Http\Requests\User\UpdateUserRequest;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $search = $request->string('search')->trim()->toString();
        $status = $request->string('status')->toString();
        $sort = $request->string('sort', 'latest')->toString();
        $currentUserId = $request->user()?->id;

        $paginator = User::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($subQuery) use ($search) {
                    $subQuery->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->when($status === 'verified', fn ($query) => $query->whereNotNull('email_verified_at'))
            ->when($status === 'unverified', fn ($query) => $query->whereNull('email_verified_at'))
            ->when($sort === 'oldest', fn ($query) => $query->oldest())
            ->when($sort === 'name', fn ($query) => $query->orderBy('name'))
            ->when(! in_array($sort, ['oldest', 'name'], true), fn ($query) => $query->latest())
            ->paginate(10);

        return response()->json([
            'data' => collect($paginator->items())
                ->map(fn (User $user) => $this->serializeUser($user, $currentUserId))
                ->values(),
            'meta' => [
                'current_page' => $paginator->currentPage(),
                'last_page' => $paginator->lastPage(),
                'per_page' => $paginator->perPage(),
                'total' => $paginator->total(),
                'from' => $paginator->firstItem(),
                'to' => $paginator->lastItem(),
            ],
            'stats' => [
                'total' => User::query()->count(),
                'verified' => User::query()->whereNotNull('email_verified_at')->count(),
                'unverified' => User::query()->whereNull('email_verified_at')->count(),
                'recent' => User::query()->where('created_at', '>=', now()->startOfMonth())->count(),
            ],
        ]);
    }

    public function show(Request $request, User $user): JsonResponse
    {
        return response()->json([
            'data' => $this->serializeUser($user, $request->user()?->id),
        ]);
    }

    public function store(StoreUserRequest $request): JsonResponse
    {
        $user = User::query()->create([
            'name' => $request->string('name')->toString(),
            'email' => $request->string('email')->toString(),
            'password' => $request->string('password')->toString(),
        ]);

        if ($request->boolean('email_verified')) {
            $user->forceFill(['email_verified_at' => now()])->save();
        }

        return response()->json([
            'message' => "Pengguna \"{$user->name}\" berhasil ditambahkan.",
            'data' => $this->serializeUser($user, $request->user()?->id),
            'redirect' => route('users.index', absolute: false),
        ], 201);
    }

    public function update(UpdateUserRequest $request, User $user): JsonResponse
    {
        $attributes = [
            'name' => $request->string('name')->toString(),
            'email' => $request->string('email')->toString(),
        ];

        if ($request->filled('password')) {
            $attributes['password'] = $request->string('password')->toString();
        }

        $user->fill($attributes);

        if ($request->boolean('email_verified')) {
            $user->email_verified_at ??= now();
        } else {
            $user->email_verified_at = null;
        }

        $user->save();

        return response()->json([
            'message' => "Data pengguna \"{$user->name}\" berhasil diperbarui.",
            'data' => $this->serializeUser($user, $request->user()?->id),
            'redirect' => route('users.index', absolute: false),
        ]);
    }

    public function destroy(Request $request, User $user): JsonResponse
    {
        if ($user->is($request->user())) {
            return response()->json([
                'message' => 'Anda tidak dapat menghapus akun yang sedang digunakan untuk login.',
            ], 422);
        }

        $name = $user->name;
        $user->delete();

        return response()->json([
            'message' => "Pengguna \"{$name}\" berhasil dihapus.",
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function serializeUser(User $user, ?int $currentUserId): array
    {
        $initials = collect(explode(' ', $user->name))
            ->filter()
            ->map(fn ($word) => mb_strtoupper(mb_substr($word, 0, 1)))
            ->take(2)
            ->implode('');

        return [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'initials' => $initials ?: 'U',
            'email_verified' => (bool) $user->email_verified_at,
            'is_current_user' => $currentUserId !== null && $user->id === $currentUserId,
            'created_date' => $user->created_at?->format('d M Y'),
            'created_time' => $user->created_at?->format('H:i').' WIB',
            'updated_at_formatted' => $user->updated_at?->format('d M Y, H:i'),
            'edit_url' => route('users.edit', ['id' => $user->id], absolute: false),
            'delete_url' => route('ajax.users.destroy', $user, absolute: false),
        ];
    }
}
