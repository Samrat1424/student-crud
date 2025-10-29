<!DOCTYPE html>
<html>
<head>
    <title>Excel Re-Export</title>
    <!-- <title> ecspe]d</title> -->
</head>
<body>
    <form action="{{('') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <label>Select Excel File:</label>
        <input type="file" name="file" required>
        <button type="submit">Re-Export Excel</button>
        <br>
        <label for = "dynamic product"> Dynamic product </label>  
    </form>
    
    


</body>
</html>

