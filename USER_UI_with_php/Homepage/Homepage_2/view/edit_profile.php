

<form method="POST" style="max-width:600px; margin:auto; padding:20px; background:#f7f7f7; border:1px solid #ccc; border-radius:10px;">
    <h2 style="text-align:center;">Edit Profile</h2>

    <label>First Name:</label>
    <input type="text" name="first_name" value="<?= htmlspecialchars($user['first_name']) ?>" required style="width:100%; padding:10px; margin-bottom:10px;">

    <label>Middle Name:</label>
    <input type="text" name="middle_name" value="<?= htmlspecialchars($user['middle_name']) ?>" style="width:100%; padding:10px; margin-bottom:10px;">

    <label>Last Name:</label>
    <input type="text" name="last_name" value="<?= htmlspecialchars($user['last_name']) ?>" required style="width:100%; padding:10px; margin-bottom:10px;">

    <label>Suffix:</label>
    <input type="text" name="suffix" value="<?= htmlspecialchars($user['suffix']) ?>" style="width:100%; padding:10px; margin-bottom:10px;">

    <label>Email Address:</label>
    <input type="email" name="email_address" value="<?= htmlspecialchars($user['email_address']) ?>" required style="width:100%; padding:10px; margin-bottom:10px;">

    <label>Cellphone Number:</label>
    <input type="text" name="cellphone_number" value="<?= htmlspecialchars($user['cellphone_number']) ?>" style="width:100%; padding:10px; margin-bottom:10px;">

    <label>Sex:</label>
    <select name="sex" style="width:100%; padding:10px; margin-bottom:10px;" required>
        <option value="Male" <?= $user['sex'] === 'Male' ? 'selected' : '' ?>>Male</option>
        <option value="Female" <?= $user['sex'] === 'Female' ? 'selected' : '' ?>>Female</option>
    </select>

    <label>Birthdate:</label>
    <input type="date" name="birthdate" value="<?= $user['birthdate'] ?>" style="width:100%; padding:10px; margin-bottom:10px;">

    <label>Province:</label>
    <input type="text" name="address_province" value="<?= htmlspecialchars($user['address_province']) ?>" style="width:100%; padding:10px; margin-bottom:10px;">

    <label>City/Municipality:</label>
    <input type="text" name="address_city_municipality" value="<?= htmlspecialchars($user['address_city_municipality']) ?>" style="width:100%; padding:10px; margin-bottom:10px;">

    <label>Barangay:</label>
    <input type="text" name="address_barangay" value="<?= htmlspecialchars($user['address_barangay']) ?>" style="width:100%; padding:10px; margin-bottom:10px;">

    <label>Purok/Village:</label>
    <input type="text" name="address_purok_village" value="<?= htmlspecialchars($user['address_purok_village']) ?>" style="width:100%; padding:10px; margin-bottom:10px;">

    <label>Street Address:</label>
    <input type="text" name="address_street_address" value="<?= htmlspecialchars($user['address_street_address']) ?>" style="width:100%; padding:10px; margin-bottom:20px;">

    <button type="submit" name="update_user_info" style="background-color:#4CAF50; color:white; padding:12px 20px; border:none; border-radius:6px; cursor:pointer; width:100%;">Update</button>
</form>