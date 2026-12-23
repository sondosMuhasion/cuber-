{{--
    واجهة قروب الفريق (محادثة نصية + إيموجي فقط — بدون أي مرفقات)
    المتغيرات المطلوبة:
      $team     : نموذج الفريق
      $canPost  : هل يستطيع المستخدم الحالي إرسال رسائل؟ (أعضاء الفريق والدكتور المشرف = نعم، مشرف النظام للاطلاع فقط)
--}}
@php
    $emojiList = ['😀','😁','😂','🤣','😊','😍','😎','🤔','😅','🙏','👍','👏','💪','🎉','✅','❤️','🔥','⭐','📌','📚','💡','✨','😢','😡','😴','🤝','👌','🫡','🌟','📝','⏰','🚀'];
@endphp
<div class="chat-layout" data-chat
    data-messages-url="{{ route('teams.messages.index', $team) }}"
    data-store-url="{{ route('teams.messages.store', $team) }}"
    data-message-url-template="{{ url('/messages/__ID__') }}"
    data-can-post="{{ $canPost ? '1' : '0' }}">
    <div class="chat-top">
        <b><svg class="ic" style="width:14px;height:14px"><use href="#i-message"/></svg> قروب {{ $team->name }}</b>
        <span data-chat-status>جارٍ الاتصال...</span>
    </div>
    <div class="chat-window">
        <div class="messages" data-chat-messages aria-live="polite">
            <div class="chat-empty">
                <svg class="ic"><use href="#i-message"/></svg>
                <b>جارٍ تحميل الرسائل...</b>
            </div>
        </div>

        {{-- شريط تعديل الرسالة (يظهر عند الضغط على "تعديل") --}}
        <div class="chat-editing" data-chat-editing>
            <span data-chat-editing-text></span>
            <button type="button" class="btn-link" data-chat-cancel-edit>إلغاء التعديل</button>
        </div>

        @if ($canPost)
            <form class="chat-send" data-chat-form autocomplete="off">
                <button type="button" class="chat-emoji-btn" data-emoji-toggle aria-label="إضافة إيموجي" title="إيموجي">😊</button>
                <div class="emoji-picker" data-emoji-picker role="menu" aria-label="قائمة الإيموجي">
                    @foreach ($emojiList as $emoji)
                        <button type="button" data-emoji="{{ $emoji }}" aria-label="إيموجي {{ $emoji }}">{{ $emoji }}</button>
                    @endforeach
                </div>
                <input type="text" data-chat-input maxlength="{{ config('injaz.chat_max_length', 1000) }}"
                    placeholder="اكتب رسالة للفريق..." aria-label="رسالة للفريق">
                <button type="submit"><svg class="ic"><use href="#i-send"/></svg><span>إرسال</span></button>
            </form>
            <p class="note mb-0" style="margin-top:8px">الرسائل نصية وإيموجي فقط — لا يمكن إرفاق صور أو ملفات في القروب.</p>
        @else
            <div class="chat-readonly">أنت تتصفح القروب للاطلاع فقط — المشاركة متاحة لأعضاء الفريق والدكتور المشرف.</div>
        @endif
    </div>
</div>
