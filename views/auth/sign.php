<?php 
    ob_start();
?>
  <style>
    :root {
      --blue: #0b2a5b;
      --blue-hover: #12397d;
      --white: #ffffff;
      --bg: #f3f6fb;
      --border: #cfd8e6;
      --text: #1b2433;
    }

    * { box-sizing: border-box; }

    body {
      margin: 0;
      min-height: 100vh;
      display: grid;
      place-items: center;
      background: var(--bg);
      font-family: system-ui, -apple-system, "Segoe UI", Roboto, Arial, sans-serif;
      color: var(--text);
    }

    main {
      width: 100%;
      max-width: 400px;
      padding: 16px;
    }

    form {
      background: var(--white);
      padding: 32px 28px;
      border-radius: 10px;
      border-top: 5px solid var(--blue);
      box-shadow: 0 6px 24px rgba(11, 42, 91, 0.12);
    }

    h1 {
      margin: 0 0 24px;
      font-size: 1.5rem;
      color: var(--blue);
    }

    label {
      display: block;
      margin-bottom: 6px;
      font-size: 0.9rem;
      font-weight: 600;
      color: var(--blue);
    }

    input {
      width: 100%;
      padding: 11px 12px;
      margin-bottom: 18px;
      font-size: 1rem;
      border: 1px solid var(--border);
      border-radius: 6px;
      background: var(--white);
      color: var(--text);
    }

    input:focus {
      outline: none;
      border-color: var(--blue);
      box-shadow: 0 0 0 3px rgba(11, 42, 91, 0.2);
    }

    button {
      width: 100%;
      padding: 12px;
      font-size: 1rem;
      font-weight: 600;
      color: var(--white);
      background: var(--blue);
      border: none;
      border-radius: 6px;
      cursor: pointer;
      transition: background 0.2s;
    }

    button:hover { background: var(--blue-hover); }

    button:focus-visible {
      outline: 3px solid rgba(11, 42, 91, 0.35);
      outline-offset: 2px;
    }

    .message {
      margin-bottom: 20px;
      padding: 12px 14px;
      border-radius: 6px;
      font-size: 0.9rem;
      border: 1px solid transparent;
    }

    .message.success {
      background: #e7f6ec;
      color: #14532d;
      border-color: #a7dbb8;
    }

    .message.danger {
      background: #fdeaea;
      color: #7f1d1d;
      border-color: #f1b0b0;
    }

    .switch {
      margin: 20px 0 0;
      text-align: center;
      font-size: 0.9rem;
    }

    .switch a {
      color: var(--blue);
      font-weight: 600;
      text-decoration: none;
    }

    .switch a:hover { text-decoration: underline; }
  </style>

    <main>
    <form action="/expensetraker/store" method="post">
        <h1>Sign up</h1>

        <?php if (!empty($response)): ?>
            <div class="message <?= $response['success'] ? 'success': 'danger' ?>" role="alert">
            <?= htmlspecialchars($response['message']) ?>
            </div>
      <?php endif; ?>

        <label for="fullname">Full name</label>
        <input type="text" id="fullname" name="fullname" required autocomplete="fullname">

        <label for="email">Email</label>
        <input type="email" id="email" name="email" placeholder="you@example.com" required autocomplete="email">

        <label for="password">Password</label>
        <input type="password" id="password" name="password" minlength="8" required autocomplete="new-password">

        <button type="submit" name="sign">Create account</button>

        <p class="switch">Already have an account? <a href="/expensetraker/login">Log in</a></p>
    </form>
    </main>
<?php 
    $title = "Sign Up";
    $content = ob_get_clean();
    require __DIR__. "/../layer.php"; 
?>