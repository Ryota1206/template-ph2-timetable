
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    
    <title>管理者画面</title>
</head>
<main>
    <body>
<p>
    申請中の件数：{{$entries->count()}}件
</p>
@forelse($entries as $entry)
<p>{{$entry->course->name}}</p>
<p>{{$entry->user?->name ?? '申請者不明'}}
    <form method="POST" action="/admin/entries/{{$entry->id}}/approve">
        @csrf
        <button type="submit">承認</button>
</form>
<form method="POST" action="/admin/entries/{{$entry->id}}/reject">
    @csrf
    <button type="submit">却下</button>
@empty
<p>申請中の授業はありません。</p>
@endforelse
</body>
</main>
