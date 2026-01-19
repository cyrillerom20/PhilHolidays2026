<?php
date_default_timezone_set("Asia/Manila");

$phTime = new DateTime("now", new DateTimeZone("Asia/Manila"));
$nyTime = new DateTime("now", new DateTimeZone("America/New_York"));
$japanTime = new DateTime("now", new DateTimeZone("Asia/Tokyo"));
?>
<!DOCTYPE html>
<html>
<head>
<title>PHILIPPINE HOLIDAYS 2026</title>
<style>

body {
    margin: 0;
    font-family: 'Poppins', sans-serif;
    background: #fef9f6; 
    color: #1c1c1c;
}


header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 22px 28px;
    background: linear-gradient(90deg, #ff416c, #ff4b2b); 
    color: #fff;
    font-weight: 600;
    font-size: 26px;
    letter-spacing: 0.5px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.12);
    border-bottom-left-radius: 12px;
    border-bottom-right-radius: 12px;
}


.section-title {
    margin: 30px 28px 15px;
    font-size: 22px;
    font-weight: 600;
    color: #ff5733; 
    border-left: 6px solid #ffbd69; 
    padding-left: 12px;
}

.holiday-container {
    padding: 10px 28px 40px;
    display: grid;
    grid-template-columns: repeat(4, minmax(240px, 1fr));
    gap: 24px;
}

.card {
    border-radius: 18px;
    overflow: hidden;
    position: relative;
    cursor: pointer;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    box-shadow: 0 6px 18px rgba(0,0,0,0.08);
}

.card:hover {
    transform: translateY(-10px);
    box-shadow: 0 12px 28px rgba(0,0,0,0.18);
}

.card img {
    width: 100%;
    height: 160px;
    object-fit: cover;
    border-bottom: 1px solid #e0e0e0;
    transition: transform 0.35s ease;
}

.card:hover img {
    transform: scale(1.08);
}

.card-content {
    padding: 16px;
    font-size: 15px;
    font-weight: 500;
    text-align: center;
}

.card-content strong {
    font-size: 16px;
}

.card.national {
    background: linear-gradient(135deg, #ffcccc, #ffe6e6); 
    color: #d90429; 
}

.card.local {
    background: linear-gradient(135deg, #cce7ff, #e6f4ff); 
    color: #0077b6; 
}

.tooltip {
    display: none;
    position: absolute;
    inset: 0;
    background: rgba(0,0,0,0.65);
    color: #fff;
    padding: 18px;
    font-size: 13px;
    line-height: 1.5;
    overflow-y: auto;
    border-radius: 18px;
}

.card:hover .tooltip {
    display: block;
}

/* FOOTER */
footer {
    background: linear-gradient(90deg, #ff416c, #ff4b2b);
    color: #fff;
    padding: 20px;
    text-align: center;
    font-size: 14px;
    margin-top: 20px;
    letter-spacing: 0.3px;
    box-shadow: 0 -4px 12px rgba(0,0,0,0.08);
    border-top-left-radius: 12px;
    border-top-right-radius: 12px;
}

/* RESPONSIVE GRID */
@media(max-width:1200px){
    .holiday-container{grid-template-columns: repeat(3, minmax(240px,1fr));}
}
@media(max-width:900px){
    .holiday-container{grid-template-columns: repeat(2, minmax(240px,1fr));}
}
@media(max-width:600px){
    .holiday-container{grid-template-columns: 1fr;}
}
</style>

</head>

<body>

<header>
<div>PHILIPPINE HOLIDAYS 2026</div>
<div><?= date("l, F j, Y | h:i A"); ?></div>
</header>

<div class="section-title">National Holidays</div>
<div class="holiday-container">

<div class="card"><img src="images/new-year.jpg"><div class="card-content"><strong>New Year's Day</strong><br>January 1, 2026</div></div>

<div class="card"><img src="images/araw-kagitingan.jpg"><div class="card-content"><strong>Araw ng Kagitingan</strong><br>April 9, 2026</div></div>

<div class="card"><img src="images/labor.jpg"><div class="card-content"><strong>Labor Day</strong><br>May 1, 2026</div></div>

<div class="card"><img src="images/independence.jpg"><div class="card-content"><strong>Independence Day</strong><br>June 12, 2026</div></div>

<div class="card"><img src="images/heroes.png"><div class="card-content"><strong>National Heroes Day</strong><br>August 31, 2026</div></div>

<div class="card"><img src="images/bonifacio.jpg"><div class="card-content"><strong>Bonifacio Day</strong><br>November 30, 2026</div></div>

<div class="card"><img src="images/christmas.jpg"><div class="card-content"><strong>Christmas Day</strong><br>December 25, 2026</div></div>

<div class="card"><img src="images/rizal.jpg"><div class="card-content"><strong>Rizal Day</strong><br>December 30, 2026</div></div>

</div>


<div class="section-title">Local Holidays - Angeles City, Pampanga</div>
<div class="holiday-container">

<div class="card"><img src="images/angeles1.png"><div class="card-content"><strong>Founding Anniversary</strong><br>March 8, 2026</div></div>

<div class="card"><img src="images/ninoy.png"><div class="card-content"><strong>Ninoy Aquino Day</strong><br>August 21, 2026</div></div>

<div class="card"><img src="images/pampanga.jpg"><div class="card-content"><strong>Pampanga Day</strong><br> December 11, 2026</div></div>

<div class="card"><img src="images/lanaval.png"><div class="card-content"><strong>La Naval Festival</strong><br>October 11, 2026</div></div>

<div class="card"><img src="images/goodfriday.png"><div class="card-content"><strong>Good Friday</strong><br>April 3, 2026</div></div>

<div class="card"><img src="images/fiesta.jpg"><div class="card-content"><strong>Barangay Fiesta</strong><br>October 31, 2026</div></div>

<div class="card"><img src="images/sinukwan.png"><div class="card-content"><strong>Sinukwan Festival</strong><br>December 2026</div></div>

<div class="card"><img src="images/fernandino.png"><div class="card-content"><strong>Pyestang Fernandino</strong><br>May 30, 2026</div></div>

</div>


<footer>
Philippines: <?= $phTime->format("M d, Y - h:i A"); ?> |
USA (New York): <?= $nyTime->format("M d, Y - h:i A"); ?> |
Japan: <?= $japanTime->format("M d, Y - h:i A"); ?><br><br>
Created by: <strong>Cyrille Angel S. Romero</strong>
</footer>

</body>
</html>
