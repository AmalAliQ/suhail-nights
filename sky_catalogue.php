<?php
$shuttle_fee = 35;
$scope_fee = 60;
$seat_limit = 6;

$sky_nights = array(
    "ORI11" => array(
        "title" => "Orion Nebula Deep-Sky Night",
        "date" => "2026-12-11",
        "day" => "11 Dec 2026",
        "start" => "20:00",
        "camp" => "Yabrin Plateau",
        "target" => "Orion Nebula and the Winter Hexagon",
        "fee" => 120,
        "level" => "Beginner",
        "image" => "orion.svg",
        "story" => "A guided walk through the winter constellations, followed by telescope time on the Orion Nebula. The guide explains how to star-hop from Orion's Belt to Sirius and Aldebaran."
    ),
    "GEM14" => array(
        "title" => "Geminid Meteor Vigil",
        "date" => "2026-12-14",
        "day" => "14 Dec 2026",
        "start" => "21:30",
        "camp" => "Asfar Dunes Camp, Al-Ahsa",
        "target" => "Geminid meteor shower",
        "fee" => 140,
        "level" => "All levels",
        "image" => "geminids.svg",
        "story" => "Guests lie back on floor cushions facing the eastern sky and count meteors with a tally sheet. Arabic coffee and dates are served at midnight."
    ),
    "MOON17" => array(
        "title" => "Moon Craters Evening",
        "date" => "2026-12-17",
        "day" => "17 Dec 2026",
        "start" => "18:30",
        "camp" => "Uqair Shore Flats",
        "target" => "Lunar craters along the shadow line",
        "fee" => 85,
        "level" => "Family",
        "image" => "moon.svg",
        "story" => "An early session for families. Each child receives a crater map and marks the craters found through the eyepiece."
    ),
    "QUA03" => array(
        "title" => "Quadrantid Dawn Watch",
        "date" => "2027-01-03",
        "day" => "3 Jan 2027",
        "start" => "03:30",
        "camp" => "Nairiyah Plain",
        "target" => "Quadrantid meteor shower",
        "fee" => 130,
        "level" => "All levels",
        "image" => "quadrantids.svg",
        "story" => "A pre-dawn session that ends with breakfast at sunrise. Warm clothing is required because the plain is cold before dawn."
    ),
    "THU08" => array(
        "title" => "Thuraya Family Night",
        "date" => "2027-01-08",
        "day" => "8 Jan 2027",
        "start" => "19:00",
        "camp" => "Asfar Dunes Camp, Al-Ahsa",
        "target" => "The Pleiades cluster (Thuraya)",
        "fee" => 95,
        "level" => "Family",
        "image" => "thuraya.svg",
        "story" => "The guide tells the Arabic stories of Thuraya and shows the cluster through binoculars first and a telescope second."
    ),
    "SUH15" => array(
        "title" => "Suhail Southern Horizon Night",
        "date" => "2027-01-15",
        "day" => "15 Jan 2027",
        "start" => "22:00",
        "camp" => "Yabrin Plateau",
        "target" => "Suhail (Canopus) low in the south",
        "fee" => 160,
        "level" => "Experienced",
        "image" => "suhail.svg",
        "story" => "A late session at the darkest camp on the calendar. Guests find Suhail above the southern horizon and photograph it with their own cameras."
    )
);

function pass_total($fee, $seats, $ride, $scope_addon)
{
    global $shuttle_fee, $scope_fee;
    $total = $fee * $seats;
    if ($ride == "shuttle") {
        $total = $total + $shuttle_fee * $seats;
    }
    if ($scope_addon == 1) {
        $total = $total + $scope_fee;
    }
    return $total;
}
?>
