<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Enter Registration Key</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f8f9fa; margin: 0; padding: 0; }
        .container { max-width: 400px; margin: 50px auto; padding: 20px; }
        .card { background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        h1 { text-align: center; margin-bottom: 30px; color: #333; }
        .form-group { margin-bottom: 20px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; color: #555; }
        input[type="text"] { 
            width: 100%; 
            padding: 12px; 
            border: 1px solid #ddd; 
            border-radius: 4px; 
            font-size: 16px;
            box-sizing: border-box;
            text-transform: uppercase;
            font-family: monospace;
            letter-spacing: 2px;
        }
        .btn { 
            width: 100%; 
            padding: 12px; 
            background: #28a745; 
            color: white; 
            border: none; 
            border-radius: 4px; 
            cursor: pointer; 
            font-size: 16px;
        }
        .btn:hover { background: #1e7e34; }
        .error { color: #dc3545; font-size: 14px; margin-top: 5px; }
        .links { text-align: center; margin-top: 20px; }
        .links a { color: #007cba; text-decoration: none; }
        .links a:hover { text-decoration: underline; }
        .info { 
            background: #e3f2fd; 
            border: 1px solid #2196f3; 
            padding: 15px; 
            border-radius: 4px; 
            margin-bottom: 20px; 
            color: #1565c0;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="card">
            <h1>Registration Key Required</h1>
            
            <div class="info">
                <strong>Registration is by invitation only.</strong><br>
                Please enter your 16-character registration key to proceed.
            </div>
            
            <form method="POST" action="{{ route('register.verify-key') }}">
                @csrf
                
                <div class="form-group">
                    <label for="registration_key">Registration Key:</label>
                    <input 
                        type="text" 
                        id="registration_key" 
                        name="registration_key" 
                        value="{{ old('registration_key') }}" 
                        maxlength="16"
                        placeholder="XXXXXXXXXXXXXXXX"
                        required
                    >
                    @error('registration_key')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>
                
                <button type="submit" class="btn">Verify Key</button>
            </form>
            
            <div class="links">
                <a href="{{ route('login') }}">Already have an account? Login</a>
            </div>
        </div>
    </div>

    <script>
        // Auto uppercase input
        document.getElementById('registration_key').addEventListener('input', function(e) {
            e.target.value = e.target.value.toUpperCase();
        });
    </script>
</body>
</html>