<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <title>SocialMedia</title>
</head>

<body>
    <div class="min-h-screen flex items-center justify-center bg-gray-100">
        <div class="w-full max-w-md bg-white rounded-lg shadow-lg p-6">
            <h2 class="text-2xl font-bold text-center">Edit account </h2>
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif


            <form action="{{ route('student.update', $student->id) }}" method="POST" class="space-y-4">
                @csrf
                @method('PUT')

                <input type="text" name="name" value="{{ old('name', $student->name) }}" placeholder="Nom complet"
                    class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring">


                <input type="text" name="address" value="{{ old('address', $student->address) }}"
                    placeholder="Adresse" class="w-full px-3 py-2 border rounded-md">


                <input type="text" name="phone" value="{{ old('phone', $student->phone) }}" placeholder="Téléphone"
                    class="w-full px-3 py-2 border rounded-md">


                <input type="email" name="email" value="{{ old('email', $student->email) }}"
                    placeholder="Adresse email" class="w-full px-3 py-2 border rounded-md">


                <div>
                    <label class="text-sm text-gray-600">Date of birth</label>
                    <input type="date" name="birth_date" value="{{ old('birth_date', $student->birth_date) }}"
                        class="w-full px-3 py-2 border rounded-md">
                </div>

                <select name="town_id" class="w-full px-3 py-2 border rounded-md">
                    <option value="">Select a city</option>
                    @foreach ($towns as $town)
                        <option value="{{ $town->id }}" @if ($town->id == old('town_id', $student->town_id)) selected @endif>
                            {{ $town->name }}
                        </option>
                    @endforeach
                </select>

                <button type="submit"
                    class="w-full bg-green-600 text-white py-2 d-block mb-4 rounded-md  font-semibold hover:bg-green-700">
                    Update
                </button>
            </form>
            <div class="mt-4">
                <a href="{{ route('welcome', ['student' => $student->id]) }}">Back</a>
            </div>
        </div>

    </div>
</body>

</html>
