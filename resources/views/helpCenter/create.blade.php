<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create FAQ</title>
</head>
<body>
    <div class="container">
        <h1>Add FAQ</h1>
        <form action="{{ route('help.center.store') }}" method="POST">
            @csrf
            <div>
                <label for="question">Question</label>
                <input type="text" name="question" id="question" required>
            </div>
            <div>
                <label for="answer">Answer</label>
                <textarea name="answer" id="answer" rows="5" required></textarea>
            </div>
            <button type="submit">Save</button>
        </form>
    </div>
</body>
</html>
