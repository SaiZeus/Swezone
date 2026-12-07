<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Ticket</title>
<style>
@foreach($fontFaces as $face)
@font-face {
    font-family: '{{ $face['family'] }}';
    font-style: normal;
    font-weight: {{ $face['weight'] }};
    src: url('{{ $face['path'] }}') format('truetype');
}
@endforeach

@page { margin: 0; }
html, body { margin: 0; padding: 0; }
body { font-family: '{{ $defaultFont }}', sans-serif; }

/*
 * The ticket is absolutely positioned at the page origin, so nothing sits in
 * the normal flow. That makes it impossible for DomPDF to push content onto a
 * second page (the blank first page you saw).
 */
.ticket {
    position: absolute;
    left: 0;
    top: 0;
    width: {{ $width }}px;
    height: {{ $height }}px;
    background: #ffffff;
}
.ticket-bg {
    position: absolute;
    left: 0;
    top: 0;
    width: {{ $width }}px;
    height: {{ $height }}px;
}

.el { position: absolute; }
.el-table { border-collapse: collapse; }
.el-table td { padding: 0; margin: 0; }

.el-qr { background: #ffffff; }
.el-qr img { position: absolute; left: 0; top: 0; }
</style>
</head>
<body>

<div class="ticket">

    @if($background)
        <img class="ticket-bg" src="{{ $background }}" alt="">
    @endif

    @foreach($items as $e)
        @php
            $box = 'left:' . $e['x'] . 'px;top:' . $e['y'] . 'px;'
                 . 'width:' . $e['w'] . 'px;height:' . $e['h'] . 'px;';

            $rotate = ((float) $e['rotation'] != 0)
                ? 'transform:rotate(' . $e['rotation'] . 'deg);transform-origin:center center;'
                : '';
        @endphp

        @if($e['type'] === 'qr')
            @if($e['qr'])
                <div class="el el-qr" style="{{ $box }}{{ $rotate }}">
                    <img src="{{ $e['qr'] }}" alt=""
                         style="width:{{ $e['w'] }}px;height:{{ $e['h'] }}px;">
                </div>
            @endif
        @elseif($e['text'] !== '')
            {{-- A table cell centres the text vertically; DomPDF's line-height centring sits too low and clips descenders. --}}
            <div class="el" style="{{ $box }}{{ $rotate }}">
                <table class="el-table" cellpadding="0" cellspacing="0"
                       style="width:{{ $e['w'] }}px;height:{{ $e['h'] }}px;">
                    <tr>
                        <td align="center" valign="middle"
                            style="width:{{ $e['w'] }}px;height:{{ $e['h'] }}px;text-align:center;vertical-align:middle;white-space:nowrap;line-height:1.2;font-size:{{ $e['fontSize'] }}px;color:{{ $e['color'] }};font-family:'{{ $e['fontFamily'] }}', '{{ $defaultFont }}', sans-serif;font-weight:{{ $e['bold'] ? 'bold' : 'normal' }};">{{ $e['text'] }}</td>
                    </tr>
                </table>
            </div>
        @endif
    @endforeach

</div>

</body>
</html>