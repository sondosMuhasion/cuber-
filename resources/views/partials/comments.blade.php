{{--
    قائمة التعليقات + نموذج إضافة تعليق (تُستخدم في صفحة المهمة والإعلان)
    المتغيرات المطلوبة:
      $comments    : مجموعة التعليقات (with('author'))
      $action      : رابط إرسال التعليق الجديد (POST)
      $deleteRoute : اسم مسار حذف التعليق (DELETE)
--}}
@php
    $commentFieldId = 'comment-body-'.substr(md5($action), 0, 8);
@endphp
<div class="panel" id="comments">
    <div class="panel-head">
        <h3><svg class="ic" style="width:18px;height:18px"><use href="#i-message"/></svg> النقاش والتعليقات</h3>
        <span class="sub">{{ $comments->count() }} تعليق</span>
    </div>

    @if ($comments->isEmpty())
        <div class="empty" style="padding:22px 16px">
            <b>لا توجد تعليقات بعد</b>
            <p>كن أول من يشارك سؤالاً أو ملاحظة حول هذا المحتوى.</p>
        </div>
    @else
        <div class="comment-list">
            @foreach ($comments as $comment)
                @php $canDelete = auth()->user()->can('delete', $comment); @endphp
                <div class="comment">
                    @include('partials.avatar', ['user' => $comment->author, 'class' => 'avatar-sm'])
                    <div class="comment-body">
                        <div class="comment-head">
                            <b>
                                @if ($comment->author->id !== auth()->id())
                                    <a href="{{ route('users.show', $comment->author) }}">{{ $comment->author->name }}</a>
                                @else
                                    {{ $comment->author->name }}
                                @endif
                            </b>
                            @if ($comment->author->isDoctor())
                                <span class="pill no-dot done">دكتور</span>
                            @elseif ($comment->author->isAdmin())
                                <span class="pill no-dot soon">مشرف النظام</span>
                            @endif
                            <time>{{ injaz_date($comment->created_at, true) }}</time>
                            @if ($canDelete)
                                <form method="POST" action="{{ route($deleteRoute, $comment) }}" data-confirm="هل تريد حذف هذا التعليق؟" style="margin-right:auto">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-link danger"><svg class="ic"><use href="#i-trash"/></svg>حذف</button>
                                </form>
                            @endif
                        </div>
                        <p class="comment-text">{{ $comment->body }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ $action }}" class="comment-form">
        @csrf
        <label for="{{ $commentFieldId }}">أضف تعليقاً</label>
        <textarea id="{{ $commentFieldId }}" name="body" class="textarea" rows="3" maxlength="1000"
            placeholder="اكتب سؤالك أو ملاحظتك هنا..." required>{{ old('body') }}</textarea>
        @error('body')
            <p class="form-error">{{ $message }}</p>
        @enderror
        <div>
            <button type="submit" class="btn btn-dark btn-sm"><svg class="ic"><use href="#i-send"/></svg>إضافة التعليق</button>
        </div>
    </form>
</div>
