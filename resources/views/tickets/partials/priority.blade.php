@php($priorityStyles = ['low' => 'bg-slate-100 text-slate-600', 'medium' => 'bg-amber-50 text-amber-700', 'urgent' => 'bg-rose-50 text-rose-700'])
<span class="priority-badge {{ $priorityStyles[$priority] ?? 'text-slate-500' }}"><span class="h-1.5 w-1.5 rounded-full bg-current"></span>{{ \App\Models\Ticket::PRIORITIES[$priority] ?? $priority }}</span>
