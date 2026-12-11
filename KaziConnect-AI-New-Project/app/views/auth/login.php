
<div class="auth">
    <span class="eyebrow">WELCOME BACK</span>

    <h1>Sign in</h1>

    <form class="form" method="post" action="<?=e(url('login'))?>">

        <input type="hidden" name="_csrf" value="<?=e(csrf_token())?>">

        <label>
            Email
            <input type="email" name="email" required autocomplete="email">
        </label>

        <label>
            Password
            <input type="password" name="password" required autocomplete="current-password">
        </label>

        <div class="forgot-password-link">
            <a href="<?=e(url('forgot-password'))?>">
                Forgot Password?
            </a>
        </div>

        <button class="button" type="submit">Sign in</button>
    </form>

    <p>
        New here?
        <a href="<?=e(url('register'))?>">Create an account</a>
    </p>
</div>
