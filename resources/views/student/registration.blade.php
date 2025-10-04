<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Registration</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 20px;
            display: flex;
            gap: 40px;
        }

        h2 {
            margin-bottom: 10px;
        }

        form {
            width: 400px;
        }

        label {
            display: block;
            margin-top: 10px;
            font-weight: bold;
        }

        input, textarea, select {
            width: 100%;
            padding: 6px;
            margin-top: 4px;
            box-sizing: border-box;
        }

        button {
            margin-top: 15px;
            padding: 10px;
            width: 100%;
            background-color: #4CAF50;
            color: white;
            border: none;
            font-size: 16px;
            cursor: pointer;
        }

        button:hover {
            background-color: #45a049;
        }

        .student-table {
            flex-grow: 1;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            text-align: left;
            padding: 8px;
            border-bottom: 1px solid #ddd;
        }

        th {
            background-color: #f2f2f2;
        }

        #result {
            margin-top: 10px;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <!-- Form Section -->
    <div class="form-container">
        <h2>Student Registration</h2>

        <form id="registration-form">
            <label>ID Number:</label>
            <input type="text" name="id_number" required>

            <label>First Name:</label>
            <input type="text" name="first_name" required>

            <label>Middle Name:</label>
            <input type="text" name="middle_name">

            <label>Last Name:</label>
            <input type="text" name="last_name" required>

            <label>Course:</label>
            <input type="text" name="course">

            <label>Year Level:</label>
            <input type="text" name="year_level">

            <label>Birth Date:</label>
            <input type="date" name="birth_date" required>

            <label>Age:</label>
            <input type="number" name="age" required>

            <label>Status:</label>
            <input type="text" name="status">

            <label>Father Name:</label>
            <input type="text" name="father_name">

            <label>Mother Name:</label>
            <input type="text" name="mother_name">

            <label>Parents Address:</label>
            <textarea name="parents_address"></textarea>

            <label>Parents Tel No:</label>
            <input type="text" name="parents_tel_no">

            <label>Birth Place:</label>
            <input type="text" name="birth_place">

            <label>Gender:</label>
            <input type="text" name="gender">

            <label>Citizenship:</label>
            <input type="text" name="citizenship">

            <label>Religion:</label>
            <input type="text" name="religion">

            <label>Emergency Contact Person:</label>
            <input type="text" name="emergency_contact_person">

            <label>Emergency Contact Number:</label>
            <input type="text" name="emergency_contact_number">

            <label>Address:</label>
            <textarea name="address"></textarea>

            <button type="submit">Register</button>
        </form>

        <div id="result"></div>
    </div>

    <!-- Student List Section -->
    <div class="student-table">
        <h2>Registered Students</h2>
        <table id="students-table">
            <thead>
                <tr>
                    <th>ID #</th>
                    <th>Name</th>
                    <th>Course</th>
                    <th>Year</th>
                </tr>
            </thead>
            <tbody>
                <!-- Rows will be populated by JavaScript -->
            </tbody>
        </table>
    </div>

    <!-- JavaScript -->
    <script>
        const tableBody = document.querySelector('#students-table tbody');
        const resultDiv = document.getElementById('result');

        async function loadStudents() {
            const res = await fetch('/api/students');
            const data = await res.json();
            tableBody.innerHTML = '';
            data.forEach(student => {
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td>${student.id_number}</td>
                    <td>${student.first_name} ${student.last_name}</td>
                    <td>${student.course || '-'}</td>
                    <td>${student.year_level || '-'}</td>
                `;
                tableBody.appendChild(row);
            });
        }

        document.getElementById('registration-form').addEventListener('submit', async function (e) {
            e.preventDefault();
            const form = e.target;
            const formData = new FormData(form);
            const jsonData = {};
            formData.forEach((value, key) => {
                jsonData[key] = value;
            });

            try {
                const response = await fetch('/api/students', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify(jsonData)
                });

                const data = await response.json();
                if (response.ok) {
                    resultDiv.style.color = 'green';
                    resultDiv.textContent = data.message || 'Registered successfully!';
                    form.reset();
                    await loadStudents();
                } else {
                    resultDiv.style.color = 'red';
                    resultDiv.textContent = data.message || 'Something went wrong.';
                }
            } catch (error) {
                console.error(error);
                resultDiv.style.color = 'red';
                resultDiv.textContent = 'Error submitting form.';
            }
        });

        // Load students on page load
        loadStudents();
    </script>
</body>
</html>
