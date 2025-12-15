<?php
session_start();

function generatePassword($length, $special) {
    $chars = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
    $special_chars = '!@#$%^&*()_+{}:"<>?|[];\',./`~';
    $password = '';
    $use_special_chars = $special > 0 ? true : false;

    for ($i = 0; $i < $length; $i++) {
        $char_type = rand(1, 4);
        if ($char_type == 1) {
            $password .= substr(str_shuffle($chars), 0, 1);
        } elseif ($char_type == 2) {
            $password .= substr(str_shuffle($chars), 0, 1);
        } elseif ($char_type == 3 && $use_special_chars) {
            $password .= substr(str_shuffle($special_chars), 0, 1);
            $special--;
            if ($special == 0) {
                $use_special_chars = false;
            }
        } else {
            $password .= substr(str_shuffle($chars), 0, 1);
        }
    }

    return $password;
}

function calculatePasswordStrength($password) {
    $length = strlen($password);
    $hasUppercase = preg_match('/[A-Z]/', $password);
    $hasLowercase = preg_match('/[a-z]/', $password);
    $hasDigits = preg_match('/\d/', $password);
    $hasSpecialChars = preg_match('/[^A-Za-z0-9]/', $password);

    $strength = 0;
    $strength += $length * 4;
    $strength += ($hasUppercase ? 1 : 0) * 10;
    $strength += ($hasLowercase ? 1 : 0) * 10;
    $strength += ($hasDigits ? 1 : 0) * 10;
    $strength += ($hasSpecialChars ? 1 : 0) * 15;

    if ($strength < 50) return ['score' => 1, 'label' => 'Weak', 'color' => 'red'];
    if ($strength < 75) return ['score' => 2, 'label' => 'Fair', 'color' => 'orange'];
    if ($strength < 100) return ['score' => 3, 'label' => 'Good', 'color' => 'yellow'];
    return ['score' => 4, 'label' => 'Strong', 'color' => 'green'];
}

$password = '';
$strength = null;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $length = $_POST["length"];
    $special = $_POST["special"];
    $password = generatePassword($length, $special);
    $strength = calculatePasswordStrength($password);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Complex Password Generator</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/tailwindcss/2.2.19/tailwind.min.css" rel="stylesheet">
    <style>
        .custom-range {
            -webkit-appearance: none;
            width: 100%;
            height: 10px;
            border-radius: 5px;
            background: #4a5568;
            outline: none;
        }
        .custom-range::-webkit-slider-thumb {
            -webkit-appearance: none;
            appearance: none;
            width: 20px;
            height: 20px;
            border-radius: 50%;
            background: #63b3ed;
            cursor: pointer;
        }
        .custom-range::-moz-range-thumb {
            width: 20px;
            height: 20px;
            border-radius: 50%;
            background: #63b3ed;
            cursor: pointer;
        }
        .strength-meter {
            width: 100px;
            height: 10px;
            background-color: #e2e8f0;
            border-radius: 5px;
            overflow: hidden;
        }
        .strength-meter-fill {
            height: 100%;
            border-radius: 5px;
            transition: width 0.3s ease;
        }
    </style>
</head>
<body class="bg-gray-900 min-h-screen flex flex-col items-center justify-center p-4 text-gray-300">
    <div class="bg-gray-800 rounded-lg shadow-lg p-6 w-full max-w-2xl">
        <h1 class="text-3xl font-bold text-center text-blue-400 mb-6">Complex Password Generator</h1>
        
        <form method="POST" action="">
            <div class="mb-6">
                <label for="length" class="block text-sm font-medium mb-2">
                    Password Length: <span id="length-value" class="font-bold">16</span>
                </label>
                <input type="range" id="length" name="length" min="8" max="32" value="16" class="custom-range">
            </div>
            
            <div class="mb-6">
                <label for="special" class="block text-sm font-medium mb-2">
                    Special Characters: <span id="special-value" class="font-bold">4</span>
                </label>
                <input type="range" id="special" name="special" min="0" max="16" value="4" class="custom-range">
            </div>
            
            <button type="submit" name="generate" id="generate-btn"
                    class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded transition duration-300 ease-in-out transform hover:scale-105 mb-4">
                Generate Password
            </button>
        </form>
        
        <?php if (!empty($password)): ?>
            <div class="mt-6 bg-gray-700 border border-gray-600 rounded p-3 flex justify-between items-center">
                <span class="font-mono text-lg"><?php echo htmlspecialchars($password); ?></span>
                <div class="flex items-center space-x-2">
                    <div class="strength-meter">
                        <div class="strength-meter-fill bg-<?php echo $strength['color']; ?>-500" style="width: <?php echo $strength['score'] * 25; ?>%;"></div>
                    </div>
                    <span class="text-sm text-<?php echo $strength['color']; ?>-500"><?php echo $strength['label']; ?></span>
                    <button class="copy-btn text-blue-400 hover:text-blue-300 focus:outline-none" data-password="<?php echo htmlspecialchars($password); ?>">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                            <path d="M8 3a1 1 0 011-1h2a1 1 0 110 2H9a1 1 0 01-1-1z"/>
                            <path d="M6 3a2 2 0 00-2 2v11a2 2 0 002 2h8a2 2 0 002-2V5a2 2 0 00-2-2 3 3 0 01-3 3H9a3 3 0 01-3-3z"/>
                        </svg>
                    </button>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <script>
        const lengthSlider = document.getElementById('length');
        const lengthValue = document.getElementById('length-value');
        const specialSlider = document.getElementById('special');
        const specialValue = document.getElementById('special-value');

        lengthSlider.addEventListener('input', function () {
            lengthValue.textContent = this.value;
        });

        specialSlider.addEventListener('input', function () {
            specialValue.textContent = this.value;
        });

        document.querySelector('.copy-btn')?.addEventListener('click', function() {
            const password = this.dataset.password;
            navigator.clipboard.writeText(password).then(() => {
                const originalText = this.innerHTML;
                this.innerHTML = '<span class="text-green-500">Copied!</span>';
                setTimeout(() => {
                    this.innerHTML = originalText;
                }, 2000);
            });
        });
    </script>
</body>
</html>