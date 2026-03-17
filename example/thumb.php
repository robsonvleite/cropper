<?php

require "../vendor/autoload.php";

$thumb = new \Renato\Cropper\Cropper("cache", 75, 5, true);
//$thumb->flush();

echo "<p><img src='{$thumb->make("images/image.jpg", 200)}' alt='Happy Coffe' title='Happy Coffe'></p>";
echo "<p><img src='{$thumb->make("images/image.jpg", 400)}' alt='Happy Coffe' title='Happy Coffe'></p>";
echo "<p><img src='{$thumb->make("images/image.jpg", 400,400)}' alt='Happy Coffe' title='Happy Coffe'></p>";
echo "<p><img src='{$thumb->make("images/image.jpg", 1200,628)}' alt='Happy Coffe' title='Happy Coffe'></p>";
echo "<p><img src='{$thumb->make("images/image.jpg", 200,600)}' alt='Happy Coffe' title='Happy Coffe'></p>";

echo "<p><img src='{$thumb->make("images/image.png", 200)}' alt='Happy Coffe' title='Happy Coffe'></p>";
echo "<p><img src='{$thumb->make("images/image.png", 400)}' alt='Happy Coffe' title='Happy Coffe'></p>";
echo "<p><img src='{$thumb->make("images/image.png", 400,400)}' alt='Happy Coffe' title='Happy Coffe'></p>";
echo "<p><img src='{$thumb->make("images/image.png", 1200,628)}' alt='Happy Coffe' title='Happy Coffe'></p>";
echo "<p><img src='{$thumb->make("images/image.png", 200,600)}' alt='Happy Coffe' title='Happy Coffe'></p>";

echo "<p><img src='{$thumb->make("images/image.webp", 200)}' alt='Happy Coffe' title='Happy Coffe'></p>";
echo "<p><img src='{$thumb->make("images/image.webp", 400)}' alt='Happy Coffe' title='Happy Coffe'></p>";
echo "<p><img src='{$thumb->make("images/image.webp", 400,400)}' alt='Happy Coffe' title='Happy Coffe'></p>";
echo "<p><img src='{$thumb->make("images/image.webp", 1200,628)}' alt='Happy Coffe' title='Happy Coffe'></p>";
echo "<p><img src='{$thumb->make("images/image.webp", 200,600)}' alt='Happy Coffe' title='Happy Coffe'></p>";

//$thumb->flush("images/image.jpg");
//$thumb->flush("images/image.png");
//$thumb->flush("images/image.webp");
//$thumb->flush();