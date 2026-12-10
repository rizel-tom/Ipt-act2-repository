ipt102 name: tommongao rizel section: BSIT 3-A



reflection


1. Why does books-api.php send a Content-Type: application/json header, but catalog.php does not?

books-api.php is an API endpoint designed to return raw structured data, so it sends the Content-Type: application/json header to tell clients and other programs to parse the response as JSON data rather than a webpage. In contrast, catalog.php renders a visual user interface, so PHP defaults to sending a text/html header to instruct the web browser to render the output as a standard HTML webpage.

2. In Part 5, why did you have to convert "1" to true and "Poetry,Classic" to an array before sending the JSON?

Data stored in a database or read from a CSV/flat file is often retrieved as plain strings (like "1" or comma-separated text), which do not accurately reflect their intended data types. Converting "1" to a boolean true and splitting "Poetry,Classic" into an array ensures the JSON output uses proper native data types so client applications can immediately iterate over lists and evaluate true/false conditions without having to parse raw strings first.

3. What would happen to another program reading your API if you forgot array_values() after filtering?

In PHP, array_filter() preserves the original array keys, which leaves gaps in the numeric index sequence (for example, keys 0, 2, and 5 instead of 0, 1, and 2). When json_encode() processes an array with non-sequential keys, it converts it into a JSON object ({"0": {...}, "2": {...}}) instead of a JSON array ([{...}, {...}]), which would cause a consuming program expecting a standard list to crash or fail when trying to loop through the data.

