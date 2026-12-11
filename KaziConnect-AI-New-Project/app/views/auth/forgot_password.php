
<div class="auth">
    <span class="eyebrow">ACCOUNT RECOVERY</span>

    <h1>Forgot Password?</h1>

    <p class="muted">
        Enter the email address associated with your KaziConnect AI account.
        We'll send you a link to reset your password.
    </p>

    <form class="form"
          method="post"
          action="<?= e(url('forgot-password')) ?>">

        <input type="hidden"
               name="_csrf"
               value="<?= e(csrf_token()) ?>">

        <label>
            Email address
            <input
                type="email"
                name="email"
                placeholder="Enter your registered email"
                autocomplete="email"
                required>
        </label>

        <button class="button" type="submit">
            Send Reset Link
        </button>
    </form>

    <p>
        Remember your password?
        <a href="<?= e(url('login')) ?>">Back to Sign In</a>
    </p>
</div>
