<html>

<head>
    <style>
        @font-face {
            font-family: "IBMPlexSansArabicRegular";
            src: url("/admin/fonts/IBMPlexSansArabic-Regular.ttf");
        }

        @font-face {
            font-family: "IBMPlexSansArabicLight";
            src: url("/admin/fonts/IBMPlexSansArabic-Light.ttf");
        }

        @font-face {
            font-family: "IBMPlexSansArabicMedium";
            src: url("/admin/fonts/IBMPlexSansArabic-SemiBold.ttf");
        }

        @font-face {
            font-family: "IBMPlexSansArabicBold";
            src: url("/admin/fonts/IBMPlexSansArabic-Bold.ttf");
        }

        body {
            font-family: 'IBMPlexSansArabicMedium';
            font-size: 14px;
        }

        @if (\Illuminate\Support\Facades\App::getLocale() == 'ar')
            * {
                direction: rtl;
            }

        @endif
        p {
            color: #000;
            line-height: 1.8;
            font-size: 14px;
        }

        img {
            display: block;
            min-width: 100%;
            max-width: 100%;
            border-radius: 10px;
        }

        figure.image {
            margin: 0
        }
    </style>
</head>

<body>
    {!! $about->content !!}
</body>

</html>
