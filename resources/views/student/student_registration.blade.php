<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Registration</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            margin: 40px;
            background-color: #f4f4f4;
        }

        h1 {
            text-align: center;
        }

        .container {
            display: flex;
            gap: 40px;
            justify-content: space-between;
            align-items: flex-start;
        }

        form {
            background: #fff;
            padding: 20px;
            border-radius: 10px;
            width: 400px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }

        form input, form select {
            width: 100%;
            margin-bottom: 10px;
            padding: 8px;
            font-size: 14px;
        }

        button {
            padding: 10px 20px;
            background-color: #3490dc;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        button:hover {
            background-color: #2779bd;
        }

        .student-table {
            flex-grow: 1;
            background: #fff;
            padding: 20px;
            border-radius: 10px;
            max-height: 600px;
            overflow-y: auto;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        table thead {
            background-color: #3490dc;
            color: white;
        }

        table th, table td {
            border: 1px solid #ddd;
            padding: 8px;
        }

        #student-count {
            font-weight: bold;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>
    <h1>Student Registration</h1>
    <div class="container">
        <form id="student-form">
            <h2>Register Student</h2>

            <!-- Basic Info -->
            <input type="text" name="id_number" placeholder="ID Number" required>
            <input type="text" name="first_name" placeholder="First Name" required>
            <input type="text" name="middle_name" placeholder="Middle Name">
            <input type="text" name="last_name" placeholder="Last Name" required>
            <input type="text" name="course" placeholder="Course">
            <input type="text" name="year_level" placeholder="Year Level">
            <input type="date" name="birth_date" placeholder="Birth Date" required>
            <input type="number" name="age" placeholder="Age" required>
            <input type="text" name="status" placeholder="Status">

            <!-- Family Info -->
            <input type="text" name="father_name" placeholder="Father's Name">
            <input type="text" name="mother_name" placeholder="Mother's Name">
            <input type="text" name="parents_address" placeholder="Parents Address">
            <input type="text" name="parents_tel_no" placeholder="Parents Tel No">

            <!-- Personal Info -->
            <input type="text" name="birth_place" placeholder="Birth Place">
            <input type="text" name="gender" placeholder="Gender">
            <input type="text" name="citizenship" placeholder="Citizenship">
            <input type="text" name="religion" placeholder="Religion">

            <!-- Emergency & Address -->
            <input type="text" name="emergency_contact_person" placeholder="Emergency Contact">
            <input type="text" name="emergency_contact_number" placeholder="Emergency Contact Number">
            <input type="text" name="address" placeholder="Address">

            <!-- Medical Info -->
            <input type="text" name="medical_history" placeholder="Medical History">
            <input type="text" name="food_or_medicine_allergy" placeholder="Food/Medicine Allergy">
            <input type="text" name="maintenance_medicine" placeholder="Maintenance Medicine">

            <!-- COVID Info -->
            <select name="covid_vaccine_status" required>
                <option value="">-- Vaccine Status --</option>
                <option value="fully_vaccinated">Fully Vaccinated</option>
                <option value="partially_vaccinated">Partially Vaccinated</option>
                <option value="not_vaccinated">Not Vaccinated</option>
            </select>
            <input type="text" name="covid_vaccine_name" placeholder="COVID Vaccine Name">
            <input type="date" name="covid_vaccine_date" placeholder="COVID Vaccine Date">

            <button type="submit">Register</button>
        </form>

        <div class="student-table">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <h2>Registered Students</h2>
                <button onclick="loadStudents()" style="background-color: #38c172;">Reload</button>
            </div>
            <div id="student-count">Total Students: 0</div>

            <table>
                <thead>
                    <tr>
                        <th>ID #</th>
                        <th>Name</th>
                        <th>Course</th>
                        <th>Year</th>
                        <th>Status</th>
                        <th>Vaccine</th>
                    </tr>
                </thead>
                <tbody id="students-table">
                    <!-- Students will be inserted here -->
                </tbody>
            </table>
        </div>
    </div>

    <script>
        const form = document.getElementById('student-form');
        const tableBody = document.getElementById('students-table');

        async function loadStudents() {
            fetch('/api/students')
                .then(response => response.json())
                .then(data => {
                    const tableBody = document.getElementById('students-table');
                    tableBody.innerHTML = '';

                    data.data.forEach(student => {
                        const row = document.createElement('tr');

                        const idCell = document.createElement('td');
                        const nameCell = document.createElement('td');
                        const courseCell = document.createElement('td');
                        const yearCell = document.createElement('td');
                        const statusCell = document.createElement('td');
                        const vaccineCell = document.createElement('td');

                        idCell.textContent = student.id_number;
                        nameCell.textContent = `${student.first_name} ${student.last_name}`;
                        courseCell.textContent = student.course;
                        yearCell.textContent = student.year_level;
                        statusCell.textContent = student.status;
                        vaccineCell.textContent = student.covid_vaccine_status;

                        row.appendChild(idCell);
                        row.appendChild(nameCell);
                        row.appendChild(courseCell);
                        row.appendChild(yearCell);
                        row.appendChild(statusCell);
                        row.appendChild(vaccineCell);

                        tableBody.appendChild(row);
                    });

                    document.getElementById('student-count').textContent = `Total Students: ${data.data.length}`;
                })
                .catch(error => console.error('Error loading students:', error));
        }

        form.addEventListener('submit', async (e) => {
            e.preventDefault();

            const formData = new FormData(form);
            const payload = Object.fromEntries(formData.entries());

            const res = await fetch('/api/students', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                },
                body: JSON.stringify(payload)
            });

            const result = await res.json();

            if (res.ok) {
                alert('Student registered successfully!');
                form.reset();
                loadStudents();
            } else {
                alert('Error: ' + JSON.stringify(result.errors));
            }
        });

        loadStudents();
    </script>
</body>
</html>
