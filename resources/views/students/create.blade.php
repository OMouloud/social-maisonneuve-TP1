<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">

    <title>Social-maisonneuve</title>
</head>

<body>
    <div class="min-h-screen flex items-center justify-center bg-gray-100">
        <div class="w-full max-w-md bg-white rounded-lg shadow-lg p-6">


            <h2 class="text-2xl font-bold text-center">Create a new account</h2>

            <form action="{{ route('student.store') }}" method="POST" class="space-y-4">
                @csrf


                <input type="text" name="name" value="{{ old('name') }}" placeholder="Full name"
                    class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring">


                <input type="text" name="address" value="{{ old('address') }}" placeholder="Address"
                    class="w-full px-3 py-2 border rounded-md">


                <input type="text" name="phone" value="{{ old('phone') }}" placeholder="Phone"
                    class="w-full px-3 py-2 border rounded-md">


                <input type="email" name="email" value="{{ old('email') }}" placeholder="E-mail address"
                    class="w-full px-3 py-2 border rounded-md">


                <div>
                    <label class="text-sm text-gray-600">Date of birth</label>
                    <input type="date" name="birth_date" value="{{ old('birth_date') }}"
                        class="w-full px-3 py-2 border rounded-md">
                </div>


                <select name="town_id" class="w-full px-3 py-2 border rounded-md">
                    <option value="">Select a city</option>
                    @foreach ($towns as $town)
                        <option value="{{ $town->id }}">
                            {{ $town->name }}
                        </option>
                    @endforeach
                </select>


                <button type="submit"
                    class="w-full bg-green-600 text-white py-2 rounded-md font-semibold hover:bg-green-700">
                    Register
                </button>


                <p class="text-center text-blue-600 cursor-pointer mt-4">
                    Do you already have an account??
                </p>
            </form>
        </div>
    </div>
</body>

</html>
