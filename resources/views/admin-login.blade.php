<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập Quản trị | Crown of Ash</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            background-color: #f4f4f5;
            color: #18181b;
            font-family: 'Be Vietnam Pro', -apple-system, BlinkMacSystemFont, sans-serif;
            -webkit-font-smoothing: antialiased;
        }
        .font-display { font-family: 'Playfair Display', Georgia, serif; }
    </style>
</head>
<body class="min-h-screen flex flex-col items-center justify-center p-4">
    <div class="w-full max-w-sm bg-white border border-zinc-200 shadow-sm p-7 space-y-6">
        <div class="space-y-2 text-center">
            <img src="/images/game/crest-demacia.png" alt="Crown of Ash" class="w-9 h-9 mx-auto object-contain">
            <h1 class="font-display text-2xl font-bold text-zinc-900">Crown of Ash</h1>
            <p class="text-xs text-zinc-500">Đăng nhập hệ thống quản trị Cloud Save &amp; Merch</p>
        </div>

        @if ($errors->any())
            <div class="p-3 text-xs bg-rose-50 border border-rose-200 text-rose-700">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('admin.login.submit') }}" class="space-y-4">
            @csrf
            <div class="space-y-1.5">
                <label for="email" class="block text-xs font-medium text-zinc-700">Email quản trị</label>
                <input id="email" name="email" type="email" value="{{ old('email', config('crown_of_ash.admin_email')) }}" required autofocus
                    class="w-full px-3 py-2 text-sm border border-zinc-300 bg-white text-zinc-900 focus:outline-none focus:border-zinc-900">
            </div>

            <div class="space-y-1.5">
                <label for="password" class="block text-xs font-medium text-zinc-700">Mật khẩu</label>
                <input id="password" name="password" type="password" required
                    class="w-full px-3 py-2 text-sm border border-zinc-300 bg-white text-zinc-900 focus:outline-none focus:border-zinc-900">
            </div>

            <label class="flex items-center gap-2 text-xs text-zinc-600 cursor-pointer">
                <input type="checkbox" name="remember" class="accent-zinc-900">
                <span>Ghi nhớ phiên đăng nhập</span>
            </label>

            <button type="submit" class="w-full cursor-pointer py-2.5 bg-zinc-900 hover:bg-zinc-800 text-white text-sm font-semibold transition-colors">
                Đăng nhập Quản trị
            </button>
        </form>

        <div class="pt-4 border-t border-zinc-100 flex items-center justify-between text-xs text-zinc-500">
            <a href="{{ route('home') }}" class="hover:text-zinc-900">← Về trang chủ game</a>
            <a href="{{ route('shop.index') }}" class="hover:text-zinc-900">Cửa hàng Merch</a>
        </div>
    </div>
</body>
</html>
