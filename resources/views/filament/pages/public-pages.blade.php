<x-filament-panels::page>
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 18px;">
        @foreach ($sections as $section)
            <section style="border: 1px solid rgba(148, 163, 184, .28); border-radius: 12px; padding: 18px; background: rgba(148, 163, 184, .05);">
                <h2 style="margin: 0 0 14px; font-size: 16px; font-weight: 600; color: #f3f4f6;">
                    {{ $section['title'] }}
                </h2>

                <div style="display: flex; flex-direction: column; gap: 12px;">
                    @foreach ($section['links'] as $link)
                        <div>
                            <a href="{{ $link['url'] }}" style="color: #f5c542; font-weight: 600; text-decoration: none;">
                                {{ $link['label'] }}
                            </a>
                            <div style="margin-top: 2px; color: #9ca3af; font-size: 12px; line-height: 1.5;">
                                {{ $link['description'] }}
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>
        @endforeach
    </div>
</x-filament-panels::page>
