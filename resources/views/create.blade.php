<form action="/products" method="POST">
    @csrf

    <input type="text" name="name" placeholder="Student Name">
    <input type="number" name="price" placeholder="Student Price">

    <button type="submit">Save Product</button>
</form>