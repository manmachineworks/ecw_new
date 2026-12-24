<?php

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $vehicle = $_GET['vehicle'] ?? 'jeep';

    $html = '';

    // Generate image HTML based on vehicle type
    if ($vehicle === 'suv') {
        $html .= "
            <img loading='lazy' decoding='async' src='assets/img/car_c_change/sedan_white.webp' alt='Black Car' class='car-image img-fluid' id='blackCar'>
            <img loading='lazy' decoding='async' src='assets/img/car_c_change/suv-car_nexa-blue.webp' alt='Red Car' class='car-image img-fluid' id='redCar'>
            <img loading='lazy' decoding='async' src='assets/img/car_c_change/suv-car_opulent_red.webp' alt='Blue Car' class='car-image img-fluid' id='blueCar'>
            <img loading='lazy' decoding='async' src='assets/img/car_c_change/suv-dual_splendid_silver.webp' alt='Green Car' class='car-image img-fluid' id='greenCar'>
        ";

        $html .= '
    <div class="row">
        <div class="container text-center">
            <div class="col-md-12">
                <div class="mr-top-40 d-flex justify-content-center">
                    <form id="colorForm" class="d-flex">
                        <div class="radio-button">
                            <input type="radio" id="black" name="color" value="black" checked>
                            <label for="black" style="background-color: white;"></label>
                        </div>

                        <div class="radio-button">
                            <input type="radio" id="red" name="color" value="red">
                            <label for="red" style="background-color: #254EDB;"></label>
                        </div>

                        <div class="radio-button">
                            <input type="radio" id="blue" name="color" value="blue">
                            <label for="blue" style="background-color: red;"></label>
                        </div>

                        <div class="radio-button">
                            <input type="radio" id="green" name="color" value="green">
                            <label for="green" style="background-color: silver;"></label>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>';
    } elseif ($vehicle === 'minivan') {
        $html .= "
            <img loading='lazy' decoding='async' src='assets/img/car_c_change/Midnight_Black.webp' alt='Black Car' class='car-image img-fluid' id='blackCar'>
            <img loading='lazy' decoding='async' src='assets/img/car_c_change/Nutmeg_Brown.webp' alt='Red Car' class='car-image img-fluid' id='redCar'>
            <img loading='lazy' decoding='async' src='assets/img/car_c_change/Poolside_Blue.webp' alt='Blue Car' class='car-image img-fluid' id='blueCar'>
            <img loading='lazy' decoding='async' src='assets/img/car_c_change/Premium_Gallant_Red.webp' alt='Green Car' class='car-image img-fluid' id='greenCar'>
        ";

        $html .= '
    <div class="row">
        <div class="container text-center">
            <div class="col-md-12">
                <div class="mr-top-40 d-flex justify-content-center">
                    <form id="colorForm" class="d-flex">
                        <div class="radio-button">
                            <input type="radio" id="black" name="color" value="black" checked>
                            <label for="black" style="background-color: #000;"></label>
                        </div>

                        <div class="radio-button">
                            <input type="radio" id="red" name="color" value="red">
                            <label for="red" style="background-color: #8b4513;"></label>
                        </div>

                        <div class="radio-button">
                            <input type="radio" id="blue" name="color" value="blue">
                            <label for="blue" style="background-color: #87ceeb;"></label>
                        </div>

                        <div class="radio-button">
                            <input type="radio" id="green" name="color" value="green">
                            <label for="green" style="background-color: red;"></label>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>';
    } elseif ($vehicle === 'sedan') {
        $html .= "
            <img loading='lazy' decoding='async' src='assets/img/car_c_change/sedan_black.webp' alt='Black Car' class='car-image img-fluid' id='blackCar'>
            <img loading='lazy' decoding='async' src='assets/img/car_c_change/sedan_blue.webp' alt='Red Car' class='car-image img-fluid' id='redCar'>
            <img loading='lazy' decoding='async' src='assets/img/car_c_change/sedan_brown.webp' alt='Blue Car' class='car-image img-fluid' id='blueCar'>
            <img loading='lazy' decoding='async' src='assets/img/car_c_change/sedan_grey.webp' alt='Green Car' class='car-image img-fluid' id='greenCar'>
        ";

        $html .= '
    <div class="row">
        <div class="container text-center">
            <div class="col-md-12">
                <div class="mr-top-40 d-flex justify-content-center">
                    <form id="colorForm" class="d-flex">
                        <div class="radio-button">
                            <input type="radio" id="black" name="color" value="black" checked>
                            <label for="black" style="background-color: #000;"></label>
                        </div>

                        <div class="radio-button">
                            <input type="radio" id="red" name="color" value="red">
                            <label for="red" style="background-color: #254EDB;"></label>
                        </div>

                        <div class="radio-button">
                            <input type="radio" id="blue" name="color" value="blue">
                            <label for="blue" style="background-color: #4B3621;"></label>
                        </div>

                        <div class="radio-button">
                            <input type="radio" id="green" name="color" value="green">
                            <label for="green" style="background-color: grey;"></label>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>';
    } elseif ($vehicle === 'jeep') {
        $html .= "
            <img loading='lazy' decoding='async' src='assets/img/car_c_change/NapoliBlack_1360x575.webp' alt='Black Car' class='car-image img-fluid' id='blackCar'>
            <img loading='lazy' decoding='async' src='assets/img/car_c_change/RedRage_1360x575.webp' alt='Red Car' class='car-image img-fluid' id='redCar'>
            <img loading='lazy' decoding='async' src='assets/img/car_c_change/EverestWhite_1360x575.webp' alt='Blue Car' class='car-image img-fluid' id='blueCar'>
            <img loading='lazy' decoding='async' src='assets/img/car_c_change/DeepGrey_1360x575.webp' alt='Green Car' class='car-image img-fluid' id='greenCar'>
        ";

        $html .= '
    <div class="row">
        <div class="container text-center">
            <div class="col-md-12">
                <div class="mr-top-40 d-flex justify-content-center">
                    <form id="colorForm" class="d-flex">
                        <div class="radio-button">
                            <input type="radio" id="black" name="color" value="black" checked>
                            <label for="black" style="background-color: #000;"></label>
                        </div>

                        <div class="radio-button">
                            <input type="radio" id="red" name="color" value="red">
                            <label for="red" style="background-color: red;"></label>
                        </div>

                        <div class="radio-button">
                            <input type="radio" id="blue" name="color" value="blue">
                            <label for="blue" style="background-color: white;"></label>
                        </div>

                        <div class="radio-button">
                            <input type="radio" id="green" name="color" value="green">
                            <label for="green" style="background-color: grey;"></label>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>';
    } else {
        $html .= "
            <img loading='lazy' decoding='async' src='assets/img/car_c_change/default_black.webp' alt='Black Car' class='car-image img-fluid' id='blackCar'>
            <img loading='lazy' decoding='async' src='assets/img/car_c_change/default_red.webp' alt='Red Car' class='car-image img-fluid' id='redCar'>
            <img loading='lazy' decoding='async' src='assets/img/car_c_change/default_blue.webp' alt='Blue Car' class='car-image img-fluid' id='blueCar'>
            <img loading='lazy' decoding='async' src='assets/img/car_c_change/default_green.webp' alt='Green Car' class='car-image img-fluid' id='greenCar'>
        ";

        $html .= '
    <div class="row">
        <div class="container text-center">
            <div class="col-md-12">
                <div class="mr-top-40 d-flex justify-content-center">
                    <form id="colorForm" class="d-flex">
                        <div class="radio-button">
                            <input type="radio" id="black" name="color" value="black" checked>
                            <label for="black" style="background-color: #000;"></label>
                        </div>

                        <div class="radio-button">
                            <input type="radio" id="red" name="color" value="red">
                            <label for="red" style="background-color: #8b4513;"></label>
                        </div>

                        <div class="radio-button">
                            <input type="radio" id="blue" name="color" value="blue">
                            <label for="blue" style="background-color: #87ceeb;"></label>
                        </div>

                        <div class="radio-button">
                            <input type="radio" id="green" name="color" value="green">
                            <label for="green" style="background-color: red;"></label>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>';
    }

    echo $html;
}
