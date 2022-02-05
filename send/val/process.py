import phonenumbers

def validate_phone_numbers(numbers):
    results = []
    for number in numbers:
        try:
            parsed_number = phonenumbers.parse(number)
            valid = phonenumbers.is_valid_number(parsed_number)
            if valid:
                carrier = phonenumbers.carrier.name_for_number(parsed_number, "en")
                region_code = phonenumbers.region_code_for_number(parsed_number)
                country_code = phonenumbers.country_code_for_number(parsed_number)
                country_name = phonenumbers.region_name_for_country_code(int(country_code))
                country_prefix = phonenumbers.format_number(phonenumbers.get_country_calling_code(int(country_code)), phonenumbers.PhoneNumberFormat.E164)
                international_format = phonenumbers.format_number(parsed_number, phonenumbers.PhoneNumberFormat.E164)
                local_format = phonenumbers.format_number(parsed_number, phonenumbers.PhoneNumberFormat.NATIONAL)
                number_type = phonenumbers.number_type(parsed_number)
                if number_type == phonenumbers.PhoneNumberType.FIXED_LINE:
                    line_type = "landline"
                elif number_type == phonenumbers.PhoneNumberType.MOBILE:
                    line_type = "mobile"
                else:
                    line_type = "unknown"
                location = ""
                geocoder = phonenumbers.geocoder.description_for_number(parsed_number, "en")
                if geocoder:
                    location = geocoder
                result = {
                    "carrier": carrier,
                    "country_code": country_code,
                    "country_name": country_name,
                    "country_prefix": country_prefix,
                    "international_format": international_format,
                    "line_type": line_type,
                    "local_format": local_format,
                    "location": location,
                    "number": str(parsed_number.national_number),
                    "valid": valid
                }
                results.append(result)
            else:
                result = {
                    "valid": valid,
                    "number": number
                }
                results.append(result)
        except phonenumbers.phonenumberutil.NumberParseException:
            result = {
                "valid": False,
                "number": number
            }
            results.append(result)
    return results
