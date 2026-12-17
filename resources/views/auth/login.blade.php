    <!DOCTYPE html>
    <html lang="en">

    <head>

        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <title>MakmurJaya Camera Store</title>

        <script src="https://cdn.tailwindcss.com"></script>

        <style>
            body {
                background-image: url('/images/Product Photography.jpeg');
                background-size: cover;
                background-position: center;
                background-repeat: no-repeat;
            }

            .glass-card {
                backdrop-filter: blur(15px);
                background: rgba(0, 0, 0, 0.55);
                border: 1px solid rgba(255, 255, 255, .2);
            }
        </style>

    </head>

    <body class="min-h-screen flex justify-center items-center">

        <div class="absolute inset-0 bg-black/65"></div>

        <div class="relative w-full max-w-md px-5">

            <div class="glass-card rounded-3xl shadow-2xl p-8">

                <div class="text-center mb-6">

                    <div class="text-6xl mb-3">
                        📷
                    </div>

                    <h1 class="text-4xl font-bold text-white">
                        MakmurJaya Camera
                    </h1>

                    <p class="text-gray-300 mt-2">
                        Professional Camera Store
                    </p>

                </div>

                @if($errors->any())

                    <div class="bg-red-500 text-white p-3 rounded-lg mb-4">

                        {{ $errors->first() }}

                    </div>

                @endif

                <form action="/login" method="POST">

                    @csrf

                    <div class="mb-4">

                        <label class="block text-blue-300 font-semibold mb-2">
                            EMAIL
                        </label>

                        <input
                            type="email"
                            name="email"
                            placeholder="admin@gmail.com"
                            required
                            class="w-full p-3 rounded-lg bg-white/10 border border-gray-400 text-white placeholder-gray-300 focus:outline-none focus:border-blue-400">

                    </div>

                    <div class="mb-6">

                        <label class="block text-blue-300 font-semibold mb-2">
                            PASSWORD
                        </label>

                        <input
                            type="password"
                            name="password"
                            placeholder="********"
                            required
                            class="w-full p-3 rounded-lg bg-white/10 border border-gray-400 text-white placeholder-gray-300 focus:outline-none focus:border-blue-400">

                    </div>

                    <button
                        type="submit"
                        class="w-full bg-blue-600 hover:bg-blue-700 py-3 rounded-lg text-white font-bold text-lg transition duration-300">

                        LOGIN

                    </button>

                </form>

                <div class="mt-6 text-center text-gray-400 text-sm">

                    © {{ date('Y') }} MakmurJaya Camera Store

                </div>

            </div>

        </div>

    </body>

    </html>