<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tạo tài khoản | Crown of Ash</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Exo+2:wght@600;700;800&family=Inter:wght@400;500;600;700&family=Titillium+Web:wght@700;900&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            background-color: #0e0d0c;
            color: #111111;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            -webkit-font-smoothing: antialiased;
        }
    </style>
</head>
<body class="relative min-h-screen flex items-center justify-center overflow-x-hidden px-4 py-12">
    <!-- Full-Bleed Crisp High-Res Game Keyart Backdrop -->
    <div class="fixed inset-0 bg-cover bg-center pointer-events-none"
         style="background-image: url('/images/game/demacia-keyart.jpg');"></div>
    <div class="fixed inset-0 pointer-events-none"
         style="background: radial-gradient(circle at center, rgba(10,12,18,0.18) 0%, rgba(10,12,18,0.58) 100%);"></div>

    <!-- Top-Left Floating Brand Mark -->
    <a href="{{ route('home') }}" class="fixed top-7 left-7 sm:left-10 z-20 inline-flex items-center gap-3 group">
        <span class="w-10 h-10 bg-[#1f1a16]/90 flex items-center justify-center rounded-[4px] group-hover:bg-[#f15a24] transition-colors shadow-lg">
            <img src="/images/game/crest-demacia.png" alt="" class="w-6 h-6 object-contain" aria-hidden="true">
        </span>
        <span class="text-[20px] font-black uppercase tracking-[0.06em] text-white group-hover:text-[#f15a24] transition-colors leading-none drop-shadow" style="font-family: 'Titillium Web', 'Exo 2', sans-serif;">
            Crown of Ash
        </span>
    </a>

    <!-- Large Centered Crisp Pure-White Register Card -->
    <main class="relative z-10 w-full max-w-[490px] min-h-[580px] bg-white shadow-[0_28px_80px_rgba(0,0,0,0.45)] px-10 sm:px-14 py-14 flex flex-col justify-between">
        <div class="space-y-7">
            <h1 class="text-center text-[30px] font-bold tracking-tight text-[#111111]">
                Tạo tài khoản
            </h1>

            @if ($errors->any())
                <div class="px-4 py-3 bg-rose-50 border border-rose-200 text-[13px] text-rose-700 rounded-[4px] space-y-1">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('register.submit') }}" class="space-y-4">
                @csrf
                <div>
                    <label for="name" class="sr-only">Tên hiển thị</label>
                    <input id="name" name="name" type="text" value="{{ old('name') }}" required autofocus
                           placeholder="TÊN HIỂN THỊ"
                           class="w-full h-14 px-4 text-[15px] font-medium bg-[#f3f3f3] border border-transparent focus:bg-white focus:border-[#111111] focus:outline-none rounded-[4px] placeholder:text-[11.5px] placeholder:font-bold placeholder:tracking-[0.08em] placeholder:text-[#888888] transition-colors">
                </div>

                <div>
                    <label for="email" class="sr-only">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required
                           placeholder="EMAIL"
                           class="w-full h-14 px-4 text-[15px] font-medium bg-[#f3f3f3] border border-transparent focus:bg-white focus:border-[#111111] focus:outline-none rounded-[4px] placeholder:text-[11.5px] placeholder:font-bold placeholder:tracking-[0.08em] placeholder:text-[#888888] transition-colors">
                </div>

                <div>
                    <label for="password" class="sr-only">Mật khẩu</label>
                    <input id="password" name="password" type="password" required minlength="6"
                           placeholder="MẬT KHẨU (TỐI THIỂU 6 KÝ TỰ)"
                           class="w-full h-14 px-4 text-[15px] font-medium bg-[#f3f3f3] border border-transparent focus:bg-white focus:border-[#111111] focus:outline-none rounded-[4px] placeholder:text-[11.5px] placeholder:font-bold placeholder:tracking-[0.08em] placeholder:text-[#888888] transition-colors">
                </div>

                <div>
                    <label for="password_confirmation" class="sr-only">Xác nhận mật khẩu</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" required minlength="6"
                           placeholder="NHẬP LẠI MẬT KHẨU"
                           class="w-full h-14 px-4 text-[15px] font-medium bg-[#f3f3f3] border border-transparent focus:bg-white focus:border-[#111111] focus:outline-none rounded-[4px] placeholder:text-[11.5px] placeholder:font-bold placeholder:tracking-[0.08em] placeholder:text-[#888888] transition-colors">
                </div>

                <div class="pt-4">
                    <button type="submit"
                            class="w-full cursor-pointer h-14 bg-[#111111] hover:bg-[#f15a24] text-white text-[13px] font-bold uppercase tracking-[0.1em] rounded-[4px] transition-colors">
                        Tạo tài khoản
                    </button>
                </div>
            </form>
        </div>

        <div class="pt-8 text-center text-[12px] font-bold uppercase tracking-[0.06em]">
            <a href="{{ route('login') }}" class="text-[#555555] hover:text-[#111111] transition-colors">
                Đã có tài khoản? Đăng nhập
            </a>
        </div>
    </main>
</body>
</html>
