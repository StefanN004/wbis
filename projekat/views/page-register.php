<page-login>
    <login-form>
        <h1>Register</h1>

        <form method="POST">
            <input type="text" name="username" class="input-primary" placeholder="Username" value="<?= htmlspecialchars($username ?? '') ?>" required>
            <input type="email" name="email" class="input-primary" placeholder="Email" value="<?= htmlspecialchars($email ?? '') ?>" required>
            <input type="tel" name="phone" class="input-primary" placeholder="Broj telefona" value="<?= htmlspecialchars($phone ?? '') ?>" required>
            <input type="password" name="password" class="input-primary" placeholder="Password" required>
            <input type="password" name="confirm_password" class="input-primary" placeholder="Confirm Password" >
            <input type="submit" class="button-primary green" value="Register">
        </form>
        <p>Already have an account? <a href=" <?= '?module=login' ?>">Login.</a></p>
    </login-form>
</page-login>