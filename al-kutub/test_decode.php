<?php
$text = "#dH-7d `d \d 7d hd ie j ,Yk d l d id g f 3 c A: d eH`c 8 @d e 2dH-e [d :3#/ H` a: >#b9 [ \"` `\n8 d\nvt1%d , q %d d #tH c 8 8 c e ud s'd ,c Td $ c";

$map = [
    'a'=>'ا', 'b'=>'ب', 'c'=>'ة', 'd'=>'ت', 'e'=>'ث', 'f'=>'ج', 'g'=>'ح', 'h'=>'خ', 'i'=>'د', 'j'=>'ذ',
    'k'=>'ر', 'l'=>'ز', 'm'=>'س', 'n'=>'ش', 'o'=>'ص', 'p'=>'ض', 'q'=>'ط', 'r'=>'ظ', 's'=>'ع', 't'=>'غ',
    'u'=>'ف', 'v'=>'ق', 'w'=>'ك', 'x'=>'ل', 'y'=>'م', 'z'=>'ن', '{'=>'ه', '|'=>'و', '}'=>'ي', '~'=>'ى',
    
    // Other guesses from earlier:
    'A'=>'أ', 'B'=>'إ', 'C'=>'آ', 'D'=>'ء', 'E'=>'ة', 'F'=>'ى', 'G'=>'ئ', 'H'=>'ؤ',
    'I'=>'لا', 'J'=>'لأ', 'K'=>'لإ', 'L'=>'لآ',
    
    ':'=>'ا', '3'=>'ل', '#'=>'ّ', '/'=>'ه', '8'=>'ي', '9'=>'ة', '@'=>'ً', '$'=>'ٍ',
    '%'=>'ٌ', '^'=>'َ', '_'=>'ِ', '&'=>'ُ', '*'=>'ْ', '`'=>'ـ', ','=>'،', '?'=>'؟',
    ';'=>'؛', '['=>'«', ']'=>'»',
];

$result = "";
for ($i = 0; $i < mb_strlen($text); $i++) {
    $char = mb_substr($text, $i, 1);
    $result .= $map[$char] ?? $char;
}

// Reverse each line
$lines = explode("\n", $result);
foreach ($lines as &$line) {
    preg_match_all('/./us', $line, $ar);
    $line = implode('', array_reverse($ar[0]));
}
echo implode("\n", $lines) . "\n";
