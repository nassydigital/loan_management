@extends('layouts.admin')

@section('title', 'View User')
@section('page-title', 'User Details')
@section('page-description', 'View user information')

@section('content')
<div class="mb-6">
    <a href="{{ route('users.index') }}" class="text-indigo-600 hover:text-indigo-800 flex items-center">
        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
        </svg>
        Back to Users
    </a>
</div>

<div class="bg-white rounded-lg shadow overflow-hidden">
    <!-- User Header -->
    <div class="bg-gradient-to-r from-indigo-600 to-indigo-800 px-6 py-8">
        <div class="flex items-center">
            <div class="w-20 h-20 bg-white rounded-full flex items-center justify-center text-indigo-600 font-bold text-2xl">
                {{ substr($user->name, 0, 1) }}
            </div>
            <div class="ml-6 text-white">
                <h2 class="text-3xl font-bold">{{ $user->name }}</h2>
                <p class="text-indigo-200 mt-1">{{ $user->email }}</p>
                @if($user->phone)
                <p class="text-indigo-200 mt-1">{{ $user->phone }}</p>
                @endif
            </div>
        </div>
    </div>

    <!-- User Details -->
    <div class="px-6 py-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Role Information -->
            <div>
                <h3 class="text-sm font-medium text-gray-500 uppercase tracking-wider mb-3">Role Information</h3>
                <div class="space-y-3">
                    <div>
                        <label class="text-xs text-gray-500">Role</label>
                        <div class="mt-1">
                            <span class="px-3 py-1 text-sm font-semibold rounded-full bg-indigo-100 text-indigo-800">
                                {{ $user->role?->display_name ?? 'No Role' }}
                            </span>
                        </div>
                    </div>
                    @if($user->role)
                    <div>
                        <label class="text-xs text-gray-500">Permissions</label>
                        <div class="mt-1 text-sm text-gray-900">
                            <div class="flex flex-wrap gap-2">
                                @php
                                    $permissions = json_decode($user->role->permissions ?? '[]', true);
                                @endphp
                                @forelse($permissions as $permission)
                                    <span class="px-2 py-1 text-xs bg-gray-100 text-gray-700 rounded">{{ $permission }}</span>
                                @empty
                                    <span class="text-gray-500">No permissions assigned</span>
                                @endforelse
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Branch Information -->
            <div>
                <h3 class="text-sm font-medium text-gray-500 uppercase tracking-wider mb-3">Branch Information</h3>
                <div class="space-y-3">
                    <div>
                        <label class="text-xs text-gray-500">Branch</label>
                        <div class="mt-1 text-sm text-gray-900">
                            {{ $user->branch?->name ?? 'No Branch Assigned' }}
                        </div>
                    </div>
                    @if($user->branch)
                    <div>
                        <label class="text-xs text-gray-500">Branch Code</label>
                        <div class="mt-1 text-sm text-gray-900">
                            {{ $user->branch->code }}
                        </div>
                    </div>
                    @if($user->branch->phone)
                    <div>
                        <label class="text-xs text-gray-500">Branch Phone</label>
                        <div class="mt-1 text-sm text-gray-900">
                            {{ $user->branch->phone }}
                        </div>
                    </div>
                    @endif
                    @endif
                </div>
            </div>

            <!-- Account Status -->
            <div>
                <h3 class="text-sm font-medium text-gray-500 uppercase tracking-wider mb-3">Account Status</h3>
                <div class="space-y-3">
                    <div>
                        <label class="text-xs text-gray-500">Status</label>
                        <div class="mt-1">
                            @if($user->status === 'active')
                                <span class="px-3 py-1 text-sm font-semibold rounded-full bg-green-100 text-green-800">Active</span>
                            @elseif($user->status === 'inactive')
                                <span class="px-3 py-1 text-sm font-semibold rounded-full bg-gray-100 text-gray-800">Inactive</span>
                            @else
                                <span class="px-3 py-1 text-sm font-semibold rounded-full bg-red-100 text-red-800">Suspended</span>
                            @endif
                        </div>
                    </div>
                    <div>
                        <label class="text-xs text-gray-500">Email Verified</label>
                        <div class="mt-1 text-sm text-gray-900">
                            {{ $user->email_verified_at ? 'Yes (' . $user->email_verified_at->format('M d, Y') . ')' : 'No' }}
                        </div>
                    </div>
                    <div>
                        <label class="text-xs text-gray-500">Last Login</label>
                        <div class="mt-1 text-sm text-gray-900">
                            {{ $user->last_login_at ? $user->last_login_at->format('M d, Y h:i A') : 'Never' }}
                        </div>
                    </div>
                </div>
            </div>

            <!-- Account Dates -->
            <div>
                <h3 class="text-sm font-medium text-gray-500 uppercase tracking-wider mb-3">Account Dates</h3>
                <div class="space-y-3">
                    <div>
                        <label class="text-xs text-gray-500">Created At</label>
                        <div class="mt-1 text-sm text-gray-900">
                            {{ $user->created_at->format('M d, Y h:i A') }}
                        </div>
                    </div>
                    <div>
                        <label class="text-xs text-gray-500">Updated At</label>
                        <div class="mt-1 text-sm text-gray-900">
                            {{ $user->updated_at->format('M d, Y h:i A') }}
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Actions -->
        <div class="mt-8 flex justify-end space-x-3">
            <a href="{{ route('users.edit', $user) }}" class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                </svg>
                Edit User
            </a>
            @if($user->id !== auth()->id())
            <form action="{{ route('users.destroy', $user) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this user?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                    </svg>
                    Delete User
                </button>
            </form>
            @endif
        </div>
    </div>
</div>
@endsection
