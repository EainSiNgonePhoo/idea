<nav class="border-b border-border px-6">
    <div class="max-w-7xl mx-auto h-17 flex items-center justify-between">
        <div>
            <a href="/">
                <img src="/images/logo.png" alt="idea" width="50">
            </a>
        </div>

        <div class="flex gap-x-5 items-center">

            @auth
                <form method="POST" action="/logout">
                    @csrf

                    <button>Log Out</button>
                </form>
            @endauth

            @guest
                <a href="/login">Sign In</a>
                <a href="/register" class="btn">Register</a>

            @endguest

        </div>
    </div>
</nav>
