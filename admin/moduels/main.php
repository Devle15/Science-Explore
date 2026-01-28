<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

<div class="clear"></div>
<div class="main"></div>
<?php
if (isset($_GET['action']) ) {
    $tam = $_GET['action'];

} else {
    $tam = '';

}
if ($tam == 'quanlydanhmucsanpham') {
    include('quanlydanhmuc/them.php'); 
    include('quanlydanhmuc/lietke.php');
    // include('quanlydanhmuc/sua.php'); 
} 
 elseif ($tam == 'suadanhmuc') {
    include('quanlydanhmuc/sua.php');
    include('quanlydanhmuc/lietke.php');
 }
elseif ($tam == 'quanlydanhmuc') {
    include('quanlydanhmucsanpham/them.php');
    include('quanlydanhmucsanpham/lietke.php');
}
 elseif ($tam == 'quanlydanhmuc') {
    include('quanlydanhmucsanpham/sua.php');
    include('quanlydanhmucsanpham/lietke.php');

   
}

elseif ($tam == 'quanlytintuc') {
    include('quanlytintuc/them.php');
    include('quanlytintuc/lietke.php');
}
elseif ($tam == 'suatintuc') {
    include('quanlytintuc/sua.php');
    include('quanlytintuc/lietke.php');
    // include('../../page_homes/timkiem.php');
}
elseif ($tam == 'quanlyuser') {
    include('quanlyuser/them.php');
    include('quanlyuser/lietke.php');
}
elseif ($tam == 'suauser') {
    include('quanlyuser/sua.php');
    include('quanlyuser/lietke.php');
    // include('../../page_homes/timkiem.php');
}
elseif ($tam == 'QLCTtintuc') {
    include('QLCTtintuc/them.php');
    include('QLCTtintuc/lietke.php');
}
elseif ($tam == 'quanlychitietbaiviet') {
    include('quanlychitietbaiviet/them.php');
    include('quanlychitietbaiviet/lietke.php');
}
elseif ($tam == 'suaCTbaiviet') {
    include('quanlychitietbaiviet/sua.php');
    include('quanlychitietbaiviet/lietke.php');
}
elseif ($tam == 'suaCTtintuc') {
    include('QLCTtintuc/sua.php');
    include('QLCTtintuc/lietke.php');
}
elseif ($tam == 'dashboard') {
    include('right.php');
}



else {
    include('right.php');
}



?>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const particleCount = 30; // Giảm số lượng nhưng tăng kích thước
    const colors = [
        'rgba(60, 200, 255, 0.6)', 
        'rgba(124, 60, 148, 0.6)',
        'rgba(176, 80, 166, 0.6)',
        'rgba(167, 119, 227, 0.6)',
        'rgba(255, 107, 107, 0.5)'
    ];
    
    for (let i = 0; i < particleCount; i++) {
        const particle = document.createElement('div');
        particle.classList.add('particle');
        
        // Kích thước lớn hơn (15-30px)
        const size = Math.random() * 30 + 45;
        particle.style.width = `${size}px`;
        particle.style.height = `${size}px`;
        
        // Vị trí ngẫu nhiên
        particle.style.left = `${Math.random() * 100}vw`;
        particle.style.top = `${Math.random() * 100}vh`;
        
        // Màu sắc
        particle.style.background = colors[Math.floor(Math.random() * colors.length)];
        
        // Animation đa dạng hơn
        particle.style.animationDelay = `${Math.random() * 5}s`;
        particle.style.animationDuration = `${8 + Math.random() * 12}s`;
        particle.style.animationName = Math.random() > 0.5 ? 'float' : 'floatReverse';
        
        document.body.appendChild(particle);
    }
});
</script>

</body>
</html>



