<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Show Screen Size</title>
</head>
<body>
    <h1>Device Screen Size</h1>
    <h2 id="screen_size"></h2>

    <script>
        function updateScreenSize() {
            let width = window.innerWidth;
            let height = window.innerHeight;
            document.getElementById("screen_size").innerHTML = `Width: ${width}px, Height: ${height}px`;
        }
        
        // Display screen size when the page loads
        updateScreenSize();
        
        // Update screen size dynamically on window resize
        window.addEventListener("resize", updateScreenSize);
    </script>
</body>
</html>
