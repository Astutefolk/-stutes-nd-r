<!DOCTYPE html> 
<html> 
<head>
    <title>Learn Web Coding</title> 
</head>
<?php
require 'vendor/autoload.php';

$phoneUtil = \libphonenumber\PhoneNumberUtil::getInstance();
$arrRegions = $phoneUtil->getSupportedRegions();

if(isset($_POST['submit'])) {
    $number = $_POST ['phone_number'];
    $region = $_POST[ 'country_code'];
    $parseNumber = $phoneUtil->parse($number, $region);
    if($phoneUtil->isValidNumber($parseNumber)) {
        echo "Number is valid: ";
        echo $phoneUtil->format($parseNumber, \libphonenumber\PhoneNumberFormat::INTERNATIONAL) ;
        echo "<br>";
        if(\libphonenumber\PhoneNumberType::MOBILE == $phoneUtil->getNumberType($parseNumber)) {
            echo "Type: Mobile";
        } elseif (\libphonenumber\PhoneNumberType::FIXED_LINE == $phoneUtil->getNumberType($parseNumber)) {
            echo "Type: Fixed Line";
        }
    } else {
        echo "Number is not valid";
    }
}
?>

<body> 
    <h1> International phone numbers validation using <u>libphonenumber </u> for PHP</h1>
    <form method="post" action="#">
        <table class="table">
            <tr> 
                <td>
                    <label>Enter Phone Number: </label>
                    <br>
                    <select name="country_code">
                        <option disabled="disabled" selected="selected">Country code</option>
                        <?php
                        foreach ($arrRegions as $region) {
                            echo "<option value=".$region."> +". $phoneUtil->getCountryCodeForRegion($region) ."‹/option›";
                        }
                        ?>
                    </select>
                    <br>
                    <input type="text" name="phone_number">
                    <input type="submit" name="submit" style="font-size: larger;">
                </td>
            </tr>
        </table>
    </form>
</body>
</html>
