
<div style="
    min-height:80vh;
    display:flex;
    align-items:center;
    justify-content:center;
">

    <div style="
        background:#ffffff;
        width:420px;
        padding:40px;
        border-radius:14px;
        box-shadow:0 20px 35px rgba(0,0,0,0.12);
        text-align:center;
    ">

        <h2 style="margin-bottom:8px; color:#1e3a8a;">
            🔐 Verify OTP
        </h2>

        <p style="color:#555; font-size:14px; margin-bottom:25px;">
            Enter the 6-digit OTP sent to your registered email
        </p>

        {{-- Success Message --}}
        @if(session('success'))
            <div style="
                background:#ecfdf5;
                color:#047857;
                padding:10px;
                border-radius:8px;
                margin-bottom:15px;
                font-size:14px;
            ">
                {{ session('success') }}
            </div>
        @endif

        {{-- Error Messages --}}
        @if($errors->any())
            <div style="
                background:#fef2f2;
                color:#b91c1c;
                padding:10px;
                border-radius:8px;
                margin-bottom:15px;
                font-size:14px;
                text-align:left;
            ">
                <ul style="margin:0; padding-left:18px;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- OTP Form --}}
        <form method="POST" action="{{ route('otp.verify') }}">
            @csrf

            <input
                type="text"
                name="otp"
                maxlength="6"
                placeholder="Enter 6-digit OTP"
                required
                style="
                    width:100%;
                    padding:12px;
                    font-size:16px;
                    text-align:center;
                    letter-spacing:4px;
                    border-radius:10px;
                    border:1px solid #ccc;
                    margin-bottom:20px;
                    outline:none;
                "
            >

            <button type="submit" style="
                width:100%;
                padding:12px;
                background:#2563eb;
                color:white;
                border:none;
                border-radius:10px;
                font-weight:600;
                cursor:pointer;
            ">
                Verify OTP
            </button>
        </form>

        {{-- Resend OTP --}}
        <form method="POST" action="{{ route('otp.resend') }}" style="margin-top:15px;">
            @csrf
            <button type="submit" style="
                background:none;
                border:none;
                color:#2563eb;
                font-weight:600;
                cursor:pointer;
                font-size:14px;
            ">
                Resend OTP
            </button>
        </form>

        <p style="margin-top:25px; font-size:12px; color:#777;">
            Didn’t receive the OTP? Check spam or resend.
        </p>
    </div>

</div>

