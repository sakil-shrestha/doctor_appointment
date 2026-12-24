<!-- NAVBAR -->

<nav class="fixed w-full z-50 glass border-b border-white/30">

    <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">

        <h1 class="text-2xl font-bold text-emerald-600">
            Clinic Nepal using ci/cd
        </h1>

        <div class="hidden md:flex gap-10 text-sm font-medium">

            <a class="hover:text-emerald-600">Home</a>
            <a class="hover:text-emerald-600">Home</a>
            <a class="hover:text-emerald-600">Doctors</a>
            <a class="hover:text-emerald-600">Doctors</a>
            <a class="hover:text-emerald-600">Doctors</a>
           
            
            <a class="hover:text-emerald-600">Appointments</a>
            <a class="hover:text-emerald-600">Contact</a>
            <a class="hover:text-emerald-600">Contact</a>

        </div>

        <div class="flex gap-3">

            @guest

                <a href="/login"
                    class="px-5 py-2 border border-emerald-500 rounded-lg text-emerald-600 hover:bg-emerald-500 hover:text-white transition">

                    Login
                </a>

                <a href="/register"
                    class="px-5 py-2 bg-emerald-500 rounded-lg text-white shadow hover:bg-emerald-600 transition">

                    Register
                </a>
            @endguest
            @auth


                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="px-5 py-2 bg-emerald-500 rounded-lg text-white shadow hover:bg-emerald-600 transition">
                        Log Out
                    </button>
                </form>
            @endauth

        </div>

    </div>

</nav>
