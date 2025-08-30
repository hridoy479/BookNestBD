<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-800 dark:text-gray-200 leading-tight">
            Edit User Role
        </h2>
    </x-slot>

    <div class="py-10 max-w-5xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white dark:bg-gray-900 shadow-lg rounded-2xl overflow-hidden">
            <div class="p-6">
                <form action="{{ route('admin.users.update', $user) }}" method="POST" class="space-y-6">
                    @csrf
                    @method('PUT')
                    <div>
                        <label for="role" class="block text-sm font-medium text-gray-700 dark:text-gray-300">User Role</label>
                        <select id="role" name="role"
                                class="mt-2 block w-full rounded-xl border-gray-300 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-200
                                focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm p-3" required>
                            <option value="user" @if($user->role == 'user') selected @endif>User</option>
                            <option value="admin" @if($user->role == 'admin') selected @endif>Admin</option>
                        </select>
                    </div>
                    <div class="flex justify-end space-x-4">
                        <a href="{{ route('admin.users.index') }}"
                                class="px-6 py-2 rounded-xl bg-gray-200 text-gray-700 dark:bg-gray-700 dark:text-gray-200
                                hover:bg-gray-300 dark:hover:bg-gray-600 transition">
                            Cancel
                        </a>
                        <button type="submit"
                                class="px-6 py-2 rounded-xl bg-indigo-600 text-white hover:bg-indigo-700 shadow-md transition">
                            Update Role
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
