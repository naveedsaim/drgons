@extends('user.layouts.master')

@section('title','Conversations')

@section('page_style')

<style>
    .container{max-width:1170px; margin:auto;}
    img{ max-width:100%;}
    .inbox_people {
        background: #f8f8f8 none repeat scroll 0 0;
        float: left;
        overflow: hidden;
        width: 40%; border-right:1px solid #c4c4c4;
    }
    .inbox_msg {
        border: 1px solid #c4c4c4;
        clear: both;
        overflow: hidden;
    }
    .top_spac{ margin: 20px 0 0;}


    .recent_heading {float: left; width:100%;}
    .srch_bar {
        display: inline-block;
        text-align: right;
        width: 60%; padding:
    }
    .headind_srch{ padding:10px 29px 10px 20px; overflow:hidden; background-color: #59b4d3; border:1px solid #c4c4c4; border-radius: 21px;}

    .recent_heading h4 {
        /* color: #05728f; */
        color: white;
        font-size: 21px;
        margin: auto;
        height: 50px;
    }
    .srch_bar input{ border:1px solid #cdcdcd; border-width:0 0 1px 0; width:80%; padding:2px 0 4px 6px; background:none;}
    .srch_bar .input-group-addon button {
        background: rgba(0, 0, 0, 0) none repeat scroll 0 0;
        border: medium none;
        padding: 0;
        color: #707070;
        font-size: 18px;
    }
    .srch_bar .input-group-addon { margin: 0 0 0 -27px;}

    .chat_ib h5{ font-size:15px; color:#464646; margin:0 0 8px 0;}
    .chat_ib h5 span{ font-size:13px; float:right;}
    .chat_ib p{ font-size:14px; color:#989898; margin:auto}
    .chat_img {
        float: left;
        width: 11%;
    }
    .chat_ib {
        float: left;
        padding: 0 0 0 15px;
        width: 88%;
    }

    .chat_people{ overflow:hidden; clear:both;}
    .chat_list {
        border-bottom: 1px solid #c4c4c4;
        margin: 0;
        padding: 18px 16px 10px;
    }
    .inbox_chat { height: 550px; overflow-y: scroll;}

    .active_chat{ background:#ebebeb;}

    .incoming_msg_img {
        display: inline-block;
        width: 6%;
    }
    .received_msg {
        display: inline-block;
        padding: 0 0 0 10px;
        vertical-align: top;
        width: 92%;
    }
    .received_withd_msg p {
        background: #ebebeb none repeat scroll 0 0;
        border-radius: 3px;
        color: #646464;
        font-size: 14px;
        margin: 0;
        padding: 5px 10px 5px 12px;
        width: 100%;
    }
    .time_date {
        color: #747474;
        display: block;
        font-size: 12px;
        margin: 8px 0 0;
    }
    .received_withd_msg { width: 57%;}
    .mesgs {
        float: left;
        width: 60%;
    }

    .sent_msg p {
        background: #05728f none repeat scroll 0 0;
        border-radius: 3px;
        font-size: 14px;
        margin: 0; color:#fff;
        padding: 5px 10px 5px 12px;
        width:100%;
    }
    .outgoing_msg{ overflow:hidden; margin:26px 0 26px;}
    .sent_msg {
        float: right;
        width: 46%;
    }
    .input_msg_write input {
        background: rgba(0, 0, 0, 0) none repeat scroll 0 0;
        border: medium none;
        color: #4c4c4c;
        font-size: 15px;
        min-height: 48px;
        width: 100%;
    }

    .type_msg {border-top: 1px solid #c4c4c4;position: relative;}
    .msg_send_btn {
        position: absolute;
        right: 0;
        top: 3px;
        bottom: 3px;
    }
    .messaging {
		padding: 0 0 50px 0;
		zoom: 0.8;
	}
    .msg_history {
        height: 516px;
        padding: 30px 15px 0 25px;
        overflow-y: auto;
        background-color: white;
    }
</style>
@endsection

@section ('page')
<div class="container">
    @include('layouts.flash_messages')
    <h3 class="">Chat</h3>
	<a href="{{ route('user.chat') }}" style="float: right;" class="btn btn-success">New</a>
    <div class="messaging">
      <div class="inbox_msg">
        <div class="inbox_people" style="background: white;width: 35%;">
          <div class="headind_srch" style="background-color: #def2f9;">
            <div class="recent_heading">
              <h4 style="color: black;">Contact List</h4>
            </div>
          </div>
          <div class="inbox_chat">
            @foreach($contacts as $contactt)
                <a href="{{ route('user.chat.open', $contactt->phone_number) }}">
                    <div class="chat_list">
                        <div class="chat_people">
                            <div class="chat_img"> <img src="{{ asset('assets/img/users/user-4.png') }}" width="40" alt="sunil"> </div>
                            <div class="chat_ib">
                                <h5 @if($userdeatails) @if($userdeatails->phone_number == $contactt->phone_number)   style="color: #71b6f9;" @endif  @endif >{{ $contactt->first_name .' '. $contactt->last_name }} <span class="chat_date">{{ $contactt->phone_number }}</span></h5>
                                
                            </div>
                        </div>
                    </div>
                </a>
            @endforeach
          </div>
        </div>
        <div class="mesgs" style="width: 65%;">
          <div class="headind_srch" style="background-color:white;">
            <div class="recent_heading">
                
             <h4 style="color: black;"> 
                <img src="{{ asset('assets/img/users/user-4.png') }}" width="40" alt="avatar">
                {{$userdeatails ? $userdeatails->first_name .' '. $userdeatails->last_name : ''}}
                <span style="float: right">
                    {{$userdeatails ? $userdeatails->phone_number : ''}}
                </span>
            </h4>
              
              
            </div>
          </div>
          <div class="msg_history" >
            @foreach($messages as $message)
                @if($message->direction == 'outbound-api')
                    <div class="outgoing_msg">
                        <img src="{{ asset('assets/img/users/user-1.png') }}" width="40" style="float: right;" alt="">
                        <div class="sent_msg">
                            <p>
                                <span>
                                    {{ $message->message_body }}
                                </span>
                            </p>
                            <span class="time_date">  {{ Timezone::convertToLocal($message->created_at,'Y-m-d H:i:s') }} </span> 
                        </div>
                    </div>
                @else
                    <div class="incoming_msg">
                        <div class="incoming_msg_img"> <img src="{{ asset('assets/img/users/user-4.png') }}" width="40" alt=""> </div>
                        <div class="received_msg">
                            <div class="received_withd_msg">
                                <p>{{ $message->message_body }}</p>
                                <span class="time_date"> {{ Timezone::convertToLocal($message->created_at,'Y-m-d H:i:s') }} </span>
                            </div>
                        </div>
                    </div>
                @endif  
                

            @endforeach
            <div id="chat_contacts">
                </div>
          </div>
          <div class="type_msg" style="background: white;">
            <div class="input_msg_write">
            <form action="{{ route('user.chat.store') }}" method="POST">
                @csrf
               	@if($userdeatails && $userdeatails->phone_number)
              		<input type="hidden" id="tosent" value="{{$userdeatails->phone_number}}" name="to"/>
				@else
					<input type="hidden" value="yes" name="new"/>
					<input type="text" id="tosent" value="" placeholder="Please enter number to send messages" name="to"/>
				@endif
              <input type="text" name="message_body" class="write_msg" placeholder="Type a message"  />
              <button class="msg_send_btn btn btn-primary" type="submit"><i class="fa fa-paper-plane" aria-hidden="true"></i></button>
              
            </form>
            </div>
          </div>
        </div>
      </div>
    </div>
</div>


@endsection
@section('page_scripts')
<script>
    checkTimer = setInterval(function() {
        loadMessageNewly();
    }, 5000);

    function loadMessageNewly()
    {
        var id =  $("#tosent").val();
        // alert(id);
        $.ajax({
            type: 'GET',
            url: '{{ route("ajax.load.message") }}',
            data:{
                _token:'{{ csrf_token() }}',
                id:id
            },
            success: function(data){
                // alert();return false;
                
                var data = JSON.parse(data);
                var msgs = data.unread_messages;
                $.each( data.unread_messages, function( key, value ) {
                    if(value.direction == 'Received'){                   
                        var chatContactHtml = "";
                        chatContactHtml += '<div class="incoming_msg">';
                        chatContactHtml += '<div class="incoming_msg_img"> <img src="{{ URL::asset("assets/img/users/user-4.png") }}" alt=""> </div>';
                        chatContactHtml += '<div class="received_msg">';
                        chatContactHtml += '<div class="received_withd_msg">';
                        chatContactHtml += '<p>'+value.message_body+'</p>';
                        chatContactHtml += '<span class="time_date">'+value.created_at+'</span>';
                        chatContactHtml += '</div>';
                        chatContactHtml += '</div>';
                        chatContactHtml += '</div>';
                        $( chatContactHtml ).prependTo( "#chat_contacts" );
                    }
                });
            }
        });
    }        
</script>
@endsection
