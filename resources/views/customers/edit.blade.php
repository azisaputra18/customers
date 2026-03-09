<!DOCTYPE html>
<html>
<head>
    <title>Edit Customer</title>

    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body class="bg-gray-100">

<div class="max-w-xl mx-auto mt-10 bg-white p-6 rounded shadow">

    <h2 class="text-xl font-bold mb-5">Edit Customer</h2>

    @if ($errors->any())
        <div class="bg-red-500 text-white p-3 rounded mb-4">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif


    <form action="/customers/{{ $customer->id }}" method="POST">

        @csrf
        @method('PUT')

        <input
            type="text"
            name="customer_code"
            value="{{ $customer->customer_code }}"
            class="border w-full p-2 mb-3 rounded"
        >

        <input
            type="text"
            name="customer_name"
            value="{{ $customer->customer_name }}"
            class="border w-full p-2 mb-3 rounded"
        >

        <input
            type="email"
            name="email"
            value="{{ $customer->email }}"
            class="border w-full p-2 mb-3 rounded"
        >

        <input
            type="text"
            name="phone"
            value="{{ $customer->phone }}"
            class="border w-full p-2 mb-3 rounded"
        >

        <textarea
            name="address"
            class="border w-full p-2 mb-3 rounded"
        >{{ $customer->address }}</textarea>

        <input
            type="text"
            name="city"
            value="{{ $customer->city }}"
            class="border w-full p-2 mb-3 rounded"
        >

        <input
            type="text"
            name="province"
            value="{{ $customer->province }}"
            class="border w-full p-2 mb-3 rounded"
        >

        <input
            type="text"
            name="postal_code"
            value="{{ $customer->postal_code }}"
            class="border w-full p-2 mb-3 rounded"
        >

        <select
            name="status"
            class="border w-full p-2 mb-4 rounded"
        >

            <option value="1" {{ $customer->status == 1 ? 'selected' : '' }}>
                Aktif
            </option>

            <option value="0" {{ $customer->status == 0 ? 'selected' : '' }}>
                Non Aktif
            </option>

        </select>


        <div class="flex gap-2">

            <button class="bg-blue-500 text-white px-4 py-2 rounded">
                Update
            </button>

            <a
                href="/customers"
                class="bg-gray-400 text-white px-4 py-2 rounded"
            >
                Kembali
            </a>

        </div>

    </form>

</div>

</body>
</html>