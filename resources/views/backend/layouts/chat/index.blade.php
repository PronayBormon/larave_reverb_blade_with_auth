@extends('backend.app')
@section('title', 'Admin Chat')

@push('styles')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        html,
        body {
            height: 100%;
        }

        .chat-main {
            height: 90vh;
        }

        .chat-wrapper {
            height: 100%;
            display: flex;
            flex-direction: column;
            background: #f8f9fa;
            min-height: 0;
        }

        .chat-header {
            height: 60px;
            background: #fff;
            border-bottom: 1px solid #ddd;
            padding: 0 15px;
            display: flex;
            align-items: center;
            flex-shrink: 0;
        }

        .chat-messages {
            flex: 1 1 auto;
            overflow-y: auto;
            padding: 15px;
            background: #f1f3f5;
            min-height: 0;
            overflow: scroll;
            height: 70vh;
        }

        .chat-input {
            background: #fff;
            border-top: 1px solid #ddd;
            padding: 12px;
            flex-shrink: 0;
        }

        .chat-bubble {
            max-width: 70%;
            padding: 8px 12px;
            border-radius: 8px;
            word-wrap: break-word;
        }

        .chat-bubble.self {
            background: #28a745;
            color: #fff;
        }

        .chat-bubble.other {
            background: #fff;
            border: 1px solid #ddd;
        }

        .list-group-item.active {
            background-color: #28a745 !important;
            color: white !important;
        }
    </style>
@endpush

@section('content')
    <div class="container-fluid chat-main">
        <div class="row h-100 shadow-sm">

            <!-- LEFT SIDEBAR -->
            <div class="col-md-3 border-end p-0 bg-white d-flex flex-column">
                <div class="p-3 border-bottom">
                    <h5>Clients</h5>
                </div>

                <div class="flex-grow-1 overflow-auto">
                    <ul class="list-group list-group-flush">
                        @foreach ($groups as $g)
                            @php
                                $groupName = $g->name ?? ($g->users->first()?->first_name ?? 'Unnamed');
                                $latestMessage = $g->messages->first();
                            @endphp

                            <a href="{{ route('chat.view', $g->id) }}"
                                class="list-group-item list-group-item-action
                           {{ isset($group) && $group->id == $g->id ? 'active' : '' }}">

                                <strong>{{ $groupName }}</strong><br>
                                <small class="text-muted"
                                    id="group-last-msg-{{ $g->id }}">
                                    {{ $latestMessage?->message }}
                                </small>
                            </a>
                        @endforeach

                        @if (!empty($users))
                            @foreach ($users as $user)
                                @php
                                    $groupName = $user->first_name ?? ($user->name ?? 'Unnamed');
                                @endphp

                                <a href="{{ route('chat.with', $user->id) }}"
                                    class="list-group-item list-group-item-action
                                {{ isset($group) && $group->users->pluck('id')->contains($user->id) ? 'active' : '' }}">
                                    <strong>{{ $groupName }}</strong><br>
                                    <small class="text-muted"
                                        id="group-last-msg-{{ $user->id }}">
                                        {{-- You can optionally show latest message if exists --}}
                                        {{ $user->latestMessage ?? 'No messages yet' }}
                                    </small>
                                </a>
                            @endforeach
                        @endif

                    </ul>
                </div>
            </div>

            <!-- RIGHT CHAT PANEL -->
            <div class="col-md-9 p-0">
                @if (isset($group))
                    <div class="chat-wrapper">

                        <!-- Header -->
                        <div class="chat-header">
                            <strong>{{ $group->name }} -{{ $group->id ?? 'Chat' }}</strong>
                            <small class="ms-2 text-success">● Online</small>
                        </div>

                        <!-- Messages -->
                        <div id="chatContainer"
                            class="chat-messages">
                            @foreach ($messages as $msg)
                                @php $isSelf = $msg->sender_id == auth()->id(); @endphp

                                <div class="d-flex mb-3 {{ $isSelf ? 'justify-content-end' : '' }}">
                                    <div class="chat-bubble {{ $isSelf ? 'self' : 'other' }}">
                                        {{ $msg->message }}

                                        @if ($msg->attachments)
                                            @foreach ($msg->attachments as $file)
                                                <div class="mt-1">
                                                    <a href="{{ $file->file_path }}"
                                                        target="_blank">
                                                        {{ basename($file->file_path) }}
                                                    </a>
                                                </div>
                                            @endforeach
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <!-- Input -->
                        <form id="chatForm"
                            class="chat-input"
                            enctype="multipart/form-data">
                            @csrf
                            <input type="hidden"
                                name="group_id"
                                value="{{ $group->id }}">

                            <div class="d-flex gap-2">
                                <input type="text"
                                    name="message"
                                    class="form-control"
                                    placeholder="Type a message"
                                    required>

                                <input type="file"
                                    name="attachments[]"
                                    class="form-control w-50"
                                    style="border: 1px solid rgb(204, 200, 200); padding: 9px;"
                                    multiple>

                                <button class="btn btn-success px-3"
                                    style="width: 100px">Send</button>
                            </div>
                        </form>

                    </div>
                @else
                    <div class="h-100 d-flex align-items-center justify-content-center">
                        <h4>Select a client to start chat</h4>
                    </div>
                @endif
            </div>

        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <script>
        $(document).ready(function() {

            const chatContainer = $('#chatContainer');
            const chatId = {{ isset($group) ? $group->id : 'null' }};
            const authId = {{ auth()->id() }};

            function scrollDown() {
                if (chatContainer.length) {
                    chatContainer.scrollTop(chatContainer[0].scrollHeight);
                }
            }

            scrollDown();

            // ================= SEND MESSAGE =================
            $('#chatForm').on('submit', function(e) {
                e.preventDefault();

                let formData = new FormData(this);

                $.ajax({
                    url: "{{ route('chat.send') }}",
                    type: "POST",
                    data: formData,
                    processData: false,
                    contentType: false,
                    success(res) {
                        if (res.status) {
                            $('#chatForm')[0].reset();
                            appendMessage(res.data);
                        }
                    },
                    error() {
                        alert('Something went wrong!');
                    }
                });
            });

            // ================= APPEND MESSAGE =================
            window.appendMessage = function(msg) {
                let isSelf = msg.sender_id == authId;
                let media = '';

                if (msg.attachments) {
                    msg.attachments.forEach(file => {
                        media += `
                    <div class="mt-1">
                        <a href="${file.file_path}" target="_blank">
                            ${file.file_path.split('/').pop()}
                        </a>
                    </div>`;
                    });
                }

                let html = `
            <div class="d-flex mb-3 ${isSelf ? 'justify-content-end' : ''}">
                <div class="chat-bubble ${isSelf ? 'self' : 'other'}">
                    ${msg.message ?? ''}${media}
                </div>
            </div>`;

                chatContainer.append(html);
                scrollDown();

                if (msg.chat_id) {
                    $('#group-last-msg-' + msg.chat_id).text(msg.message);
                }
            };

            // ================= REALTIME LISTENER =================
            if (chatId) {
                window.Echo.private(`chat.group.${chatId}`)
                    .listen('.message.sent', (res) => {
                        appendMessage(res.message);
                    });
            }

        });
    </script>
@endpush
