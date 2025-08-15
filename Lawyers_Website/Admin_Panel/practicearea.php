<style>
   /* Page background and font */
body {
    background-color: #f4f6f9;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    margin: 0;
    padding: 0;
}

/* Form container */
.practice-form {
    max-width: 600px;
    background: #fff;
    padding: 25px 30px;
    margin: 40px auto;
    border-radius: 12px;
    position: relative;
    top: 40px;
    box-shadow: 0 5px 25px rgba(0, 0, 0, 0.1);
    border-top: 6px solid #0056b3;
    transition: all 0.3s ease;
}

.practice-form:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 30px rgba(0, 0, 0, 0.15);
}

/* Form title */
.practice-form h2 {
    text-align: center;
    color: #0056b3;
    font-weight: bold;
    margin-bottom: 20px;
}

/* Labels */
.practice-form label {
    font-weight: 600;
    color: #444;
    margin-bottom: 6px;
    display: block;
}

/* Inputs, textareas, selects */
.practice-form input,
.practice-form textarea,
.practice-form select {
    width: 100%;
    padding: 10px 12px;
    border-radius: 8px;
    border: 1px solid #ccc;
    margin-bottom: 15px;
    font-size: 15px;
    transition: border-color 0.3s ease, box-shadow 0.3s ease;
}

.practice-form input:focus,
.practice-form textarea:focus,
.practice-form select:focus {
    border-color: #0056b3;
    box-shadow: 0 0 6px rgba(0, 86, 179, 0.3);
    outline: none;
}

/* Submit button */
.practice-form button {
    background: linear-gradient(45deg, #0056b3, #ff0000);
    color: #fff;
    font-size: 16px;
    font-weight: bold;
    padding: 10px;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    width: 100%;
    transition: background 0.3s ease;
}

.practice-form button:hover {
    background: linear-gradient(45deg, #004494, #cc0000);
}

/* Table styling */
table {
    width: 95%;
    margin: 50px auto;
    border-collapse: collapse;
    background: #fff;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
}

table th, table td {
    padding: 12px 15px;
    text-align: center;
    border-bottom: 1px solid #ddd;
    font-size: 14px;
}

table th {
    background: linear-gradient(45deg, #0056b3, #ff0000);
    color: #fff;
    font-weight: 600;
}

table tr:hover {
    background-color: #f1f5ff;
}

table img {
    border-radius: 5px;
}

/* Responsive */
@media (max-width: 768px) {
    .practice-form {
        padding: 20px;
        top: 20px;
    }
    table {
        font-size: 12px;
    }
    table img {
        width: 40px;
    }
}

</style>

<div class="practice-form ">
    <h2>Add Practice Area</h2>
    <form action="code.php" method="POST" enctype="multipart/form-data">
        <label>Title</label>
        <input type="text" name="title" required>

        <label>Description</label>
        <textarea name="description" required></textarea>

        <label>Speciality</label>
        <select name="speciality" required>
            <option value="">-- Select Speciality --</option>
            <?php while($row = mysqli_fetch_assoc($specialities)) { ?>
                <option value="<?php echo $row['speciality']; ?>">
                    <?php echo $row['speciality']; ?>
                </option>
            <?php } ?>
        </select>

        <label>Image</label>
        <input type="file" name="image" required>

        <button type="submit" name="submit">Add Practice Area</button>
    </form>
</div>

<?php
include_once('code.php');
?>

<h2>Practice Areas List</h2>
<table border="1" cellpadding="8" cellspacing="0" width="100%">
    <tr>
        <th>ID</th>
        <th>Title</th>
        <th>Speciality</th>
        <th>Image</th>
        <th>Description</th>
        <th>Action</th>
    </tr>
    <?php while($row = mysqli_fetch_assoc($practiceAreas)) { ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo $row['title']; ?></td>
            <td><?php echo $row['speciality']; ?></td>
            <td><img src="<?php echo $row['image']; ?>" width="60"></td>
            <td><?php echo $row['description']; ?></td>
            <td>
               <a href="?delete=<?php echo $row['id']; ?>" 
   class="btn btn-sm btn-danger" 
   onclick="return confirm('Are you sure you want to delete this?');">
   <i class="bi bi-trash"></i> Delete
</a>

            </td>
        </tr>
    <?php } ?>
</table>
