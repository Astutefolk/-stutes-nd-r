<!DOCTYPE html>
<html>
  <head>
    <title>Phone Number Validator</title>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/libphonenumber-js/1.9.21/libphonenumber-js.min.js"></script>
  </head>
  <body>
    <form>
      <label for="phone_numbers">Enter phone numbers (separated by commas):</label><br>
      <textarea id="phone_numbers" name="phone_numbers" rows="5" cols="50"></textarea><br>
      <button type="button" onclick="validatePhoneNumbers()">Validate</button>
    </form>

    <div id="result"></div>

    <script>
  function validatePhoneNumbers() {
  var numbers = document.getElementById("phone_numbers").value;
  var xhr = new XMLHttpRequest();
  xhr.open("POST", "/process.py");
  xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
  xhr.onload = function() {
    if (xhr.status === 200) {
      var response = JSON.parse(xhr.responseText);
      displayResults(response);
    } else {
      alert("Error: " + xhr.statusText);
    }
  };
  xhr.onerror = function() {
    alert("Error: " + xhr.statusText);
  };
  xhr.send("phone_numbers=" + encodeURIComponent(numbers));
}

function displayResults(results) {
  var resultDiv = document.getElementById("result");
  var html = "";
  for (var i = 0; i < results.length; i++) {
    var result = results[i];
    html += "<div>";
    html += "Number: " + result.number + "<br>";
    if (result.valid) {
      html += "Valid: Yes<br>";
      html += "Line Type: " + result.line_type + "<br>";
      html += "Location: " + result.location + "<br>";
      html += "Carrier: " + result.carrier + "<br>";
    } else {
      html += "Valid: No<br>";
    }
    html += "</div>";
  }
  resultDiv.innerHTML = html;
}

    </script>
  </body>
</html>
