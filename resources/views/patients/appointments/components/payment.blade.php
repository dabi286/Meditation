@if ($row->payment_type === 2)

    <span class="badge bg-success">{{__('messages.transaction.'.strtolower( \App\Models\Appointment::PAYMENT_TYPE[$paid]))}}</span>
@else
    <span class="badge bg-danger">{{__('messages.transaction.'.strtolower( \App\Models\Appointment::PAYMENT_TYPE[$pending]))}}</span>
@endif
