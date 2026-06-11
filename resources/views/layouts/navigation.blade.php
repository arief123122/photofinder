<nav class="bg-white border-b shadow-sm">

    <div class="max-w-7xl mx-auto px-6">

        <div class="flex justify-between items-center h-16">

            <!-- Logo -->
            <div class="flex items-center gap-8">

                <a href="{{ route('events.index') }}"
                   class="text-2xl font-bold text-orange-500">

                    PhotoFinder Admin

                </a>

                <a href="{{ route('events.index') }}"
                   class="text-gray-700 hover:text-orange-500">

                    Manage Events

                </a>

                <a href="{{ route('home') }}"
                   target="_blank"
                   class="text-gray-700 hover:text-orange-500">

                    View Website

                </a>

            </div>

            <!-- User Menu -->
            <div class="flex items-center gap-4">

                <span class="text-gray-600">

                    {{ Auth::user()->name }}

                </span>

                <a href="{{ route('profile.edit') }}"
                   class="px-4 py-2 rounded bg-gray-100">

                    Profile

                </a>

                <form method="POST"
                      action="{{ route('logout') }}">

                    @csrf

                    <button
                        type="submit"
                        class="px-4 py-2 bg-red-500 text-white rounded">

                        Logout

                    </button>

                </form>

            </div>

        </div>

    </div>

</nav>