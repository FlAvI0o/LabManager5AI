<?php
function renderStatusBadge($status) {
    $styles = [
        'in attesa' => 'bg-amber-100 text-amber-800 border-amber-200',
        'in lavorazione' => 'bg-blue-100 text-blue-800 border-blue-200',
        'completato' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
    ];
    $icons = [
        'in attesa' => 'clock',
        'in lavorazione' => 'wrench',
        'completato' => 'check-circle-2',
    ];
    
    $style = $styles[$status] ?? 'bg-gray-100 text-gray-800 border-gray-200';
    $icon = $icons[$status] ?? 'alert-circle';
    
    return "
    <span class=\"inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-medium border $style\">
        <i data-lucide=\"$icon\" class=\"w-3 h-3\"></i>
        " . ucfirst($status) . "
    </span>";
}

function renderStatCard($icon, $label, $value, $color) {
    $colors = [
        'blue' => 'bg-blue-50 text-blue-600 border-blue-100 shadow-blue-50',
        'amber' => 'bg-amber-50 text-amber-600 border-amber-100 shadow-amber-50',
        'red' => 'bg-red-50 text-red-600 border-red-100 shadow-red-50',
        'emerald' => 'bg-emerald-50 text-emerald-600 border-emerald-100 shadow-emerald-50'
    ];
    $style = $colors[$color];
    
    return "
    <div class=\"p-6 rounded-2xl border $style shadow-md\">
        <i data-lucide=\"$icon\" class=\"w-6 h-6 mb-4\"></i>
        <p class=\"text-slate-500 text-xs font-bold uppercase tracking-wider mb-1\">$label</p>
        <p class=\"text-2xl font-bold text-slate-900\">$value</p>
    </div>";
}
?>