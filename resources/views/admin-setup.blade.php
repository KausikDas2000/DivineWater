<!DOCTYPE html>
<html>
<head>
    <title>Admin Setup</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
</head>
<body style="font-family:Arial;padding:40px;max-width:400px;margin:auto">

    <h2>Divine Water Admin Setup</h2>

    <form method="POST" action="/secure-admin-setup">

        @csrf

        <input
            type="password"
            name="secret"
            placeholder="Setup Secret"
            required
            style="padding:12px;width:100%;margin-bottom:15px"
        >

        <input
            type="password"
            name="pin"
            placeholder="Enter 4-digit PIN"
            maxlength="4"
            inputmode="numeric"
            pattern="[0-9]{4}"
            required
            style="padding:12px;width:100%;margin-bottom:15px"
        >

        <button type="submit" style="padding:12px;width:100%">
            Generate Admin PIN
        </button>

    </form>

</body>
</html>
