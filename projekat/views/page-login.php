<page-login>
    <login-form>
        <h1>Welcome back</h1>

        <form method="POST">
            <input type="text" name="username" class="input-primary" placeholder="Username" value="<?= htmlspecialchars($username ?? '') ?>" required>

            <input type="password" name="password" class="input-primary" placeholder="Password" required>

            <input type="submit" class="button-primary green" value="Log in">
        </form>
        <p>Don't have an account? <a href=" <?= '?module=register' ?>">Register.</a></p>
    </login-form>
</page-login>