<!DOCTYPE html>
<html>
<head>

    <title>Tambah Customer</title>

    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

</head>

<body class="bg-gray-100">

<div class="max-w-xl mx-auto mt-10 bg-white p-6 rounded shadow">

    <h2 class="text-xl font-bold mb-5">Tambah Customer</h2>

    <form action="/customers" method="POST">

        @csrf

        <input
            type="text"
            name="customer_code"
            placeholder="Customer Code"
            class="border w-full p-2 mb-3 rounded"
        >

        <input
            type="text"
            name="customer_name"
            placeholder="Customer Name"
            class="border w-full p-2 mb-3 rounded"
        >

        <input
            type="email"
            name="email"
            placeholder="Email"
            class="border w-full p-2 mb-3 rounded"
        >

        <input
            type="text"
            name="phone"
            placeholder="Phone"
            class="border w-full p-2 mb-3 rounded"
        >

        <textarea
            name="address"
            placeholder="Address"
            class="border w-full p-2 mb-3 rounded"
        ></textarea>

        <input
            type="text"
            name="city"
            placeholder="City"
            class="border w-full p-2 mb-3 rounded"
        >

        <input
            type="text"
            name="province"
            placeholder="Province"
            class="border w-full p-2 mb-3 rounded"
        >

        <input
            type="text"
            name="postal_code"
            placeholder="Postal Code"
            class="border w-full p-2 mb-3 rounded"
        >

        <select
            name="status"
            class="border w-full p-2 mb-4 rounded"
        >

            <option value="1">Aktif</option>
            <option value="0">Non Aktif</option>

        </select>


        <div class="flex gap-2">

            <button class="bg-blue-500 text-white px-4 py-2 rounded">
                Simpan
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