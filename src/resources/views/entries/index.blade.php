<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>時間割</title>
</head>
<body>
<main>
    <form action="/logout" method="POST">
        @csrf
        <button type="submit">ログアウト</button>
    </form>
    <h1>自分の時間割</h1>
    @error('entry')
        <p role="alert">{{ $message }}</p>
    @enderror
    <form action="/courses" method="GET">
        <button type="submit">授業を登録する</button>
    </form>
<table border ="1">
    <tr>
        <th>曜日</th>
        <th>時限</th>
        <th>授業名</th>
        <th>担当教員</th>
        <th>教室</th>
        <th>受講者数</th>
        <th>申請状態</th>
        <th>操作</th>
</tr>
@forelse ($entries as $entry)
<tr>
    <td>{{$entry->course->day}}</td>
    <td>{{$entry->course->period}}</td>
    <td>{{$entry->course->name}}</td>
    <td>{{$entry->course->teacher}}</td>
    <td>{{$entry->course->room}}</td>
    <td>{{$entry->course->users_count}}人/定員{{$entry->course->capacity}}人</td>
    <td>@if($entry->status ==='pending')
        申請中
        @elseif($entry->status ==='approved')
        承認済み
        @elseif($entry->status ==='rejected')
        却下
        @endif
</td>
<td>
    @if ($entry->status ==='pending')
        <form action="/entries/{{$entry->id}}" method="POST">
            @csrf
            @method('DELETE')
            <button type="submit">申請を取り消す</button>
        </form>
    @endif
</td>

</tr>
@empty
<tr>
    <td colspan="8">
        まだ授業が登録されていません
</td>
</tr>
@endforelse
</table>
</main>
</body>
</html>
