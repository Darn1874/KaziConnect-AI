
<div class="auth">
    <span class="eyebrow">ACCOUNT RECOVERY</span>

    <h1>Reset Your Password</h1>

    <p class="muted">
        Create a new password for your KaziConnect AI account.
    </p>

    <form class="form"
          method="post"
          action="<?= e(url('reset-password')) ?>">

        <input type="hidden"
               name="_csrf"
               value="<?= e(csrf_token()) ?>">

        <input type="hidden"
               name="token"
               value="<?= e($token) ?>">

        <label>
            New Password
            <input
                type="password"
                name="password"
                minlength="10"
                autocomplete="new-password"
                placeholder="Enter your new password"
                required>
        </label>

        <label>
            Confirm New Password
            <input
                type="password"
                name="password_confirmation"
                minlength="10"
                autocomplete="new-password"
                placeholder="Confirm your new password"
                required>
        </label>

        <button type="submit" class="button">
            Reset Password
        </button>
    </form>

    <p>
        Remember your password?
        <a href="<?= e(url('login')) ?>">Back to Sign In</a>
    </p>
</div>
