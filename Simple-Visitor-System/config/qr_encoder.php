<?php
// Minimal QR encoder: version 5-L, byte mode, fixed mask 0; up to 106 bytes.
function qr_svg($text) {
    if (strlen($text)>106) throw new InvalidArgumentException('QR URL is too long (106 bytes maximum).');
    $bits='0100'.str_pad(decbin(strlen($text)),8,'0',STR_PAD_LEFT);
    foreach(str_split($text) as $c) $bits.=str_pad(decbin(ord($c)),8,'0',STR_PAD_LEFT);
    $bits.=str_repeat('0',min(4,864-strlen($bits)));
    $bits.=str_repeat('0',(8-strlen($bits)%8)%8);
    $data=array_map('bindec',str_split($bits,8));
    for($i=0;count($data)<108;$i++) $data[]=$i%2?17:236;
    $mul=function($a,$b){$r=0;while($b){if($b&1)$r^=$a;$b>>=1;$a<<=1;if($a&256)$a^=285;}return $r;};
    $g=[1];$root=1;
    for($i=0;$i<26;$i++){$next=array_fill(0,count($g)+1,0);foreach($g as $j=>$v){$next[$j]^=$v;$next[$j+1]^=$mul($v,$root);} $g=$next;$root=$mul($root,2);}
    $ecc=array_fill(0,26,0);
    foreach($data as $v){$factor=$v^array_shift($ecc);$ecc[]=0;for($j=0;$j<26;$j++)$ecc[$j]^=$mul($g[$j+1],$factor);}
    $stream='';foreach(array_merge($data,$ecc) as $v)$stream.=str_pad(decbin($v),8,'0',STR_PAD_LEFT);
    $n=37;$m=array_fill(0,$n,array_fill(0,$n,null));
    $set=function($x,$y,$v)use(&$m,$n){if($x>=0&&$x<$n&&$y>=0&&$y<$n)$m[$y][$x]=(int)$v;};
    foreach([[3,3],[33,3],[3,33]] as $c)for($dy=-4;$dy<=4;$dy++)for($dx=-4;$dx<=4;$dx++){$d=max(abs($dx),abs($dy));$set($c[0]+$dx,$c[1]+$dy,$d!==2&&$d!==4);}
    for($i=8;$i<29;$i++){$set($i,6,$i%2===0);$set(6,$i,$i%2===0);}
    for($dy=-2;$dy<=2;$dy++)for($dx=-2;$dx<=2;$dx++)$set(30+$dx,30+$dy,max(abs($dx),abs($dy))!==1);
    $format=0x77c4;
    for($i=0;$i<=5;$i++)$set(8,$i,($format>>$i)&1);
    $set(8,7,($format>>6)&1);$set(8,8,($format>>7)&1);$set(7,8,($format>>8)&1);
    for($i=9;$i<15;$i++)$set(14-$i,8,($format>>$i)&1);
    for($i=0;$i<8;$i++)$set($n-1-$i,8,($format>>$i)&1);
    for($i=8;$i<15;$i++)$set(8,$n-15+$i,($format>>$i)&1);
    $set(8,$n-8,1);
    $k=0;$up=true;
    for($right=$n-1;$right>=1;$right-=2){if($right===6)$right=5;for($i=0;$i<$n;$i++){$y=$up?$n-1-$i:$i;for($j=0;$j<2;$j++){$x=$right-$j;if($m[$y][$x]!==null)continue;$v=$k<strlen($stream)?(int)$stream[$k]:0;$k++;$set($x,$y,$v^(($x+$y)%2===0?1:0));}}$up=!$up;}
    $path='';for($y=0;$y<$n;$y++)for($x=0;$x<$n;$x++)if($m[$y][$x])$path.='M'.($x+4).' '.($y+4).'h1v1h-1z';
    return '<svg xmlns="http://www.w3.org/2000/svg" width="450" height="450" viewBox="0 0 45 45" shape-rendering="crispEdges"><rect width="45" height="45" fill="white"/><path fill="black" d="'.$path.'"/></svg>';
}
