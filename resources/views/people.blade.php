<!DOCTYPE html>
<html>
<head>
    <title>People List</title>
    
<style>
    <!DOCTYPE html>
<html>
<head>
    <title>People List</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f7f6;
            color: #333;
            margin: 0;
            padding: 0;
        }

        h1, h2 {
            text-align: center;
            color: #4CAF50;
        }

        h1 {
            margin-top: 20px;
        }

        form {
            width: 300px;
            margin: 20px auto;
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1);
        }

        label {
            font-size: 16px;
            margin-bottom: 5px;
            display: block;
        }

        input[type="text"], input[type="number"] {
            width: 100%;
            padding: 8px;
            margin: 10px 0;
            border-radius: 4px;
            border: 1px solid #ccc;
        }

        button {
            background-color: #4CAF50;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
        }

        button:hover {
            background-color: #45a049;
        }

        table {
            width: 80%;
            margin: 20px auto;
            border-collapse: collapse;
            background-color: #fff;
            box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1);
        }

        th, td {
            padding: 10px;
            text-align: center;
            border-bottom: 1px solid #ddd;
        }

        th {
            background-color: #f2f2f2;
        }

        tr:hover {
            background-color: #f9f9f9;
        }

        .btn-danger {
            background-color: #f44336;
            color: white;
            border: none;
            padding: 6px 12px;
            cursor: pointer;
            border-radius: 4px;
        }

        .btn-danger:hover {
            background-color: #e53935;
        }

        .error-message {
            color: red;
            text-align: center;
        }

        .success-message {
            color: green;
            text-align: center;}
</style>

</head>
<body>
    <h1>Add Person</h1>

    @if (session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif

    @if ($errors->any())
        <ul style="color: red;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('people.store') }}" method="POST">
        @csrf
        <label>Name:</label>
        <input type="text" placeholder = "Name" name="name" required>
        <br><br>
        <label>Age:</label>
        <input type="number" placeholder = "Age" name="age" required>
        <br><br>
        <button type="submit">Add</button>
    </form>

    <h2>People List</h2>
    <table border="1" cellpadding="10">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Age</th>
            <th>Action</th>
        </tr>
        @foreach($people as $person)
        <tr>
            <td>{{ $person->id }}</td>
            <td>{{ $person->name }}</td>
            <td>{{ $person->age }}</td>
            <th>
            <form action="{{ route('people.destroy', $person->id) }}" method="POST">
          @csrf
    @method('DELETE')
    <button type="submit" class="btn btn-danger">Delete</button>
</form>

            </th>
            

        </tr>
        @endforeach
    </table>
    <style>
    <script>
    // Ensure that the form data is valid before submission
    document.addEventListener("DOMContentLoaded", function() {
        const form = document.querySelector('form');
        
        form.addEventListener('submit', function(event) {
            const name = form.querySelector('input[name="name"]');
            const age = form.querySelector('input[name="age"]');
            
            // Check if name is empty
            if (!name.value.trim()) {
                alert("Please enter a name.");
                event.preventDefault(); // Prevent form submission
                return;
            }
            
            // Check if age is valid
            if (!age.value.trim() || isNaN(age.value) || age.value <= 0) {
                alert("Please enter a valid age.");
                event.preventDefault(); // Prevent form submission
                return;
            }
        });
        
        // Optionally, you can add functionality for handling form success or errors
        const successMessage = document.querySelector('.success-message');
        const errorMessages = document.querySelectorAll('.error-message li');

        if (successMessage) {
            setTimeout(() => {
                successMessage.style.display = "none"; // Hide success message after 3 seconds
            }, 3000);
        }

        if (errorMessages.length) {
            setTimeout(() => {
                errorMessages.forEach(item => {
                    item.style.display = "none"; // Hide error messages after 3 seconds
                });
            }, 3000);
        }
    });
</script>
</style>
</body>
</html>
