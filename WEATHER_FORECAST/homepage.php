<?php
session_start();
include("connect.php");

?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Online Weather Browsing</title>
    <link rel="stylesheet" href="stylee.css" >
    <script defer src="scriptt.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.0/css/all.min.css" integrity="sha512-DxV+EoADOkOygM4IR9yXP8Sb2qwgidEmeqAEmDKIOfPRQZOWbXCzLC6vjbZyy0vPisbH2SyW27+ddLVCN+OMzQ==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    </head>
  <body>
    <div class="header">
    <div class="navbar">
      <div class="logo">SKYCAST</div>
      <nav>
        <ul>
          <li><a href="homepage.php">Home</a></li>
          <li><a href="aboutt.php">About Us</a></li>
          <li><a href="profile.php">Profile</a></li>
        </ul>
      </nav>
    </div>
    </div>
    <div class="container">
      <div class="weather-input">
        <div class="input-group"><input 
          type="text" 
          id="userLocation" 
          placeholder="Enter a city here"/>
          <i class="fa-solid fa-search" onclick="findUserLocation()"></i>
        </div>
        <div class="weather-info">
          <img class="weatherIcon" src="" />
        <h1 class="temperature"></h1>
        <p class="feelsLike"></p>
        <div class="desc-loc">
          <p class="description"></p>
          <hr/>
          <div class="date"></div>
          <div class="city"></div>
        </div>
      
        <div class="weather-output">
        <h2 class="heading">Today's Highlights</h2>
        <div class="Highlights">
          <div class="humidity">
            Humidity
            <i class="fa-solid fa-water" onclick="findUserLocation()"></i>
            <h1 id="HValue"></h1>
          </div>
          <div class="wind-speed">
              Wind Speed
            <i class="fa-solid fa-wind"></i>
            <h1 id="WValue"></h1>
          </div>
        <div class="sun">
            <span>
              <i class="fa-solid fa-sun"></i>
              <p><span id="SRValue"></span>Sunrise</p>
            </span>
            <span>
              <i class="fa-regular fa-sun"></i>
              <p><span id="SSValue"></span>Sunset</p>
            </span>
            </div>
            <div class="cloud">
              Cloud
              <i class="fa-solid fa-cloud"></i>
              <h1 id="CValue"></h1>
            </div>
            <div class="uv-index">
              UV Index
              <i class="fa-solid fa-bacon"></i>
              <h1 id="UVValue"></h1>
            </div>
            <div class="pressure">
              Pressure
              <i class="fa-solid fa-volcano"></i>
              <h1 id="PValue"></h1>
            </div>
        </div>
        
        <h2 class="heading">24 Hour Forecast</h2>
        <div class="HourlyForecast"></div>
        
        <h2 class="heading">5 Day Forecast</h2>
        <div class="DailyForecast"></div>
        
        <h2 class="Logout"><a href="index.php">Logout</h2>
      </div>
      </div>
    </div>
  </div>
  </body>
</html>