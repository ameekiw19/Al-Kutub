<tr>
<td class="header" style="background: linear-gradient(135deg, #1B5E3B, #2D7A52); padding: 30px 0; border-radius: 12px 12px 0 0;">
<a href="{{ $url }}" style="display: inline-block; text-decoration: none;">
@if (trim($slot) === 'Laravel' || trim($slot) === 'Al-Kutub')
    <div style="display: flex; align-items: center; justify-content: center; gap: 10px;">
        <img src="{{ url('assets/static/images/logo/al-kutub-symbol.png') }}" class="logo" alt="Al-Kutub Logo" style="width: 40px; height: 40px; border-radius: 10px;">
        <span style="color: #FFFFFF; font-size: 24px; font-weight: 800; letter-spacing: -0.5px;">Al-Kutub</span>
    </div>
@else
    <span style="color: #FFFFFF; font-size: 24px; font-weight: 800;">{{ $slot }}</span>
@endif
</a>
</td>
</tr>
