<?php

namespace App\Livewire;

use App\Models\Ticket;
use App\TicketReason;
use App\TicketStatus;
use Illuminate\Validation\Rules\Enum;
use Livewire\Component;
use Livewire\WithPagination;

class Support extends Component
{
    use WithPagination;
    
    public bool $supportModal = false;
    public $reason_id = 1, $subject, $description;
    public $ticketId;

    public function show()
    {
        $this->reset();

        $this->supportModal = true;
    }

    protected function rules()
    {
        return [
            'reason_id' => ['required', new Enum(TicketReason::class)],
            'subject' => 'required|string|max:255',
            'description' => 'required|string|max:5000'
        ];
    }

    public function showTicket($id)
    {
        $this->ticketId = $id;

        $ticket = auth()->user()->tickets()->findOrFail($id);

        $this->fill([
            'reason_id' => $ticket->reason_id,
            'subject' => $ticket->subject,
            'description' => $ticket->description,
        ]);

        $this->supportModal = true;
    }

    public function edit()
    {
        $r = $this->validate();
        
        auth()->user()->tickets()->findOrFail($this->ticketId)->update($r);

        $this->notify('Ticket has been edited.');
    }

    public function create()
    {
        $r = $this->validate();
        $r['status'] = TicketStatus::Open;

        auth()->user()->tickets()->create($r);

        $this->notify('Ticket has been created.');
        
        $this->reset();
    }

    public function delete()
    {
        auth()->user()->tickets()->findOrFail($this->ticketId)->delete();

        $this->notify('Ticket has been deleted.');

        $this->reset();
    }

    private function notify($msg)
    {
        $this->dispatch('swal', details: [
            'title' => 'Success!',
            'text' => $msg,
            'icon' => 'success'
        ]);
    }

    public function render()
    {
        $tickets = auth()->user()->tickets()->latest('id')->paginate();

        return view('livewire.support', compact('tickets'));
    }
}
