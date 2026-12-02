@props([
    'variant' => 'coin',
    'behavior' => 'interactive',
    'initialMood' => 'ready',
    'sleepAfter' => 0,
])

<div {{ $attributes->merge(['class' => 'cat-mascot-shell dashboard-cat-shell dashboard-cat-shell--' . $variant]) }}>
    @if ($variant === 'resting')
        <div class="dashboard-cat-speech">
            track, organize,<br>be in control!
            <span aria-hidden="true"></span>
        </div>
        <svg class="dashboard-cat-sparkle dashboard-cat-sparkle--small" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
            <path d="M12 2L14 10L22 12L14 14L12 22L10 14L2 12L10 10L12 2Z" />
        </svg>
        <svg class="dashboard-cat-sparkle dashboard-cat-sparkle--large" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
            <path d="M12 2L14 10L22 12L14 14L12 22L10 14L2 12L10 10L12 2Z" />
        </svg>
    @endif

    <div class="dashboard-cat-character">
        <svg
            class="cat-mascot dashboard-cat-svg cat-mascot--variant-{{ $variant }}"
            viewBox="0 0 220 230"
            role="button"
            aria-label="Coinfused cat mascot, currently {{ $initialMood }}"
            data-cat-mood="{{ $initialMood }}"
            data-cat-initial-mood="{{ $initialMood }}"
            data-cat-variant="{{ $variant }}"
            data-cat-behavior="{{ $behavior }}"
            data-cat-sleep-after="{{ $sleepAfter }}"
            tabindex="0"
            focusable="true"
        >
        <g class="cat-mascot__idle">
            <g class="cat-mascot__tail">
                <path d="M151 145C174 151 188 139 185 121C183 109 192 103 199 111C208 122 201 148 187 162C176 173 162 174 151 166" fill="none" stroke="#231B2E" stroke-width="12" stroke-linecap="round" />
            </g>

            <ellipse cx="110" cy="132" rx="60" ry="52" fill="#231B2E" />

            <g class="cat-mascot__head-idle">
              <g class="cat-mascot__head">
                <g class="cat-mascot__ears">
                    <g class="cat-mascot__ear cat-mascot__ear--left">
                        <path d="M65 70L54 25C53 19 59 16 64 20L96 43L65 70Z" fill="#231B2E" />
                          <path d="M66 59L60 29L84 46L66 59Z" fill="#F7A8C4" />
                      </g>
                    <g class="cat-mascot__ear cat-mascot__ear--right">
                        <path d="M155 70L166 25C167 19 161 16 156 20L124 43L155 70Z" fill="#231B2E" />
                        <path d="M154 59L160 29L136 46L154 59Z" fill="#F7A8C4" />
                    </g>
                </g>

                <ellipse class="cat-mascot__head-shape" cx="110" cy="83" rx="52" ry="45" fill="#231B2E" />

                <g class="cat-mascot__eyes">
                    <ellipse cx="88" cy="78" rx="7" ry="8" fill="#FFFFFF" />
                    <ellipse cx="132" cy="78" rx="7" ry="8" fill="#FFFFFF" />
                </g>

                <g class="cat-mascot__pupils">
                    <circle cx="89" cy="78" r="3.3" fill="#231B2E" />
                    <circle cx="133" cy="78" r="3.3" fill="#231B2E" />
                    <circle cx="90" cy="76.5" r="1.1" fill="#FFFFFF" />
                    <circle cx="134" cy="76.5" r="1.1" fill="#FFFFFF" />
                </g>

                <g class="cat-mascot__eyelids">
                    <ellipse cx="88" cy="78" rx="7.5" ry="8.5" fill="#231B2E" />
                    <ellipse cx="132" cy="78" rx="7.5" ry="8.5" fill="#231B2E" />
                </g>

                <g class="cat-mascot__sleepy-eyes" fill="none" stroke="#FFFFFF" stroke-width="2.6" stroke-linecap="round">
                    <path d="M80 78Q88 84 96 78" />
                    <path d="M124 78Q132 84 140 78" />
                </g>

                <g class="cat-mascot__happy-eyes" fill="none" stroke="#FFFFFF" stroke-width="3" stroke-linecap="round">
                    <path d="M80 80Q88 67 96 80" />
                    <path d="M124 80Q132 67 140 80" />
                </g>

                <g class="cat-mascot__sparkle-eyes" fill="#FDE68A">
                    <path d="M88 68L90.5 76L98 78.5L90.5 81L88 89L85.5 81L78 78.5L85.5 76Z" />
                    <path d="M132 68L134.5 76L142 78.5L134.5 81L132 89L129.5 81L122 78.5L129.5 76Z" />
                </g>

                <g class="cat-mascot__worried-eyes" fill="none" stroke="#FFFFFF" stroke-width="2.5" stroke-linecap="round">
                    <path d="M79 70Q87 73 95 70" />
                    <path d="M125 70Q133 73 141 70" />
                </g>

                <g class="cat-mascot__wink-eye" fill="none" stroke="#FFFFFF" stroke-width="3" stroke-linecap="round">
                    <path d="M80 77Q88 83 96 77" />
                </g>

                <g class="cat-mascot__blush">
                    <ellipse cx="74" cy="95" rx="7" ry="3.5" fill="#F48FB1" fill-opacity="0.72" />
                    <ellipse cx="146" cy="95" rx="7" ry="3.5" fill="#F48FB1" fill-opacity="0.72" />
                </g>

                <g class="cat-mascot__mouth">
                    <path class="cat-mascot__mouth-neutral" d="M101 99C103 104 108 104 110 99C112 104 117 104 119 99" stroke="#FFFFFF" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" />
                    <path class="cat-mascot__smile" d="M100 98C103 107 108 109 110 101C112 109 117 107 120 98" stroke="#FFFFFF" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" />
                    <path class="cat-mascot__mouth-worried" d="M102 106Q110 97 118 106" stroke="#FFFFFF" stroke-width="2.5" stroke-linecap="round" />
                    <path class="cat-mascot__mouth-sleepy" d="M106 102Q110 100 114 102" stroke="#FFFFFF" stroke-width="2.2" stroke-linecap="round" />
                    <ellipse class="cat-mascot__yawn-mouth" cx="110" cy="104" rx="5" ry="7" fill="#F48FB1" stroke="#FFFFFF" stroke-width="2" />
                </g>

                <path d="M110 91L106 88L114 88Z" fill="#F7A8C4" />

                <g class="cat-mascot__counting-numbers" fill="#6D4BB3" font-family="sans-serif" font-size="8" font-weight="700">
                    <text class="cat-mascot__number cat-mascot__number--one" x="61" y="137">+1</text>
                    <text class="cat-mascot__number cat-mascot__number--two" x="157" y="128">+2</text>
                    <text class="cat-mascot__number cat-mascot__number--three" x="71" y="116">₱</text>
                </g>

                <g class="cat-mascot__whiskers" fill="none" stroke="#5B4B75" stroke-width="1.8" stroke-linecap="round">
                    <path d="M52 88L69 91M50 97L68 97M53 106L70 102" />
                    <path d="M168 91L185 88M170 97L188 97M168 102L187 106" />
                </g>
                </g>
            </g>

            <g class="cat-mascot__gold-coin">
                <g class="cat-mascot__coin-spin">
                    <circle cx="110" cy="166" r="32" fill="#F6C453" stroke="#E0A526" stroke-width="3" />
                    <circle cx="110" cy="166" r="25" fill="#FCD36A" />
                    <ellipse cx="110" cy="172" rx="8.5" ry="6.5" fill="#D99B26" />
                    <circle cx="101" cy="162" r="3.2" fill="#D99B26" />
                    <circle cx="107" cy="158" r="3.2" fill="#D99B26" />
                    <circle cx="113" cy="158" r="3.2" fill="#D99B26" />
                    <circle cx="119" cy="162" r="3.2" fill="#D99B26" />
                </g>
                <path class="cat-mascot__coin-shine" d="M91 150A27 27 0 0 1 124 143L91 179Z" fill="#FFFFFF" />
            </g>

            <g class="cat-mascot__saved-coins" fill="#F6C453" stroke="#D99B26" stroke-width="1.5">
                <g class="cat-mascot__saved-coin cat-mascot__saved-coin--one">
                    <circle cx="67" cy="119" r="7" />
                    <path d="M65 119H69M67 117V121" stroke="#9A6B18" stroke-linecap="round" />
                </g>
                <g class="cat-mascot__saved-coin cat-mascot__saved-coin--two">
                    <circle cx="154" cy="112" r="6" />
                    <path d="M152 112H156M154 110V114" stroke="#9A6B18" stroke-linecap="round" />
                </g>
            </g>

            <path class="cat-mascot__sweat" d="M168 78C168 78 162 86 162 90A6 6 0 0 0 174 90C174 86 168 78 168 78Z" fill="#8ED8F4" />

            <g class="cat-mascot__sleepy-zs" fill="#6D4BB3" font-family="sans-serif" font-weight="800">
                <text class="cat-mascot__sleepy-z cat-mascot__sleepy-z--one" x="166" y="52" font-size="10">z</text>
                <text class="cat-mascot__sleepy-z cat-mascot__sleepy-z--two" x="177" y="41" font-size="13">z</text>
                <text class="cat-mascot__sleepy-z cat-mascot__sleepy-z--three" x="190" y="27" font-size="16">z</text>
            </g>

            <g class="cat-mascot__reaction-heart" fill="#E875A4">
                <path d="M180 87C178 83 171 84 171 90C171 96 180 101 180 101C180 101 189 96 189 90C189 84 182 83 180 87Z" />
            </g>

            <g class="cat-mascot__reaction-sparkles" fill="#FDE68A">
                <path d="M179 83L182 92L191 95L182 98L179 107L176 98L167 95L176 92Z" />
                <path d="M54 111L56 117L62 119L56 121L54 127L52 121L46 119L52 117Z" />
            </g>

            <g class="cat-mascot__paws">
                <g class="cat-mascot__paw cat-mascot__paw--wave cat-mascot__paw--left">
                    <ellipse cx="79" cy="162" rx="11" ry="8" fill="#231B2E" stroke="#3B2E52" stroke-width="1.5" />
                    <ellipse cx="79" cy="162" rx="4" ry="2.5" fill="#F7A8C4" />
                </g>
                <g class="cat-mascot__paw cat-mascot__paw--right">
                    <ellipse cx="141" cy="162" rx="11" ry="8" fill="#231B2E" stroke="#3B2E52" stroke-width="1.5" />
                    <ellipse cx="141" cy="162" rx="4" ry="2.5" fill="#F7A8C4" />
                </g>
            </g>

            <g class="cat-mascot__swish cat-mascot__swish--left" fill="none" stroke="#FFFFFF" stroke-width="2.5" stroke-linecap="round">
                <path d="M45 145L54 138M42 154L51 150M50 160L56 155" />
            </g>
            <g class="cat-mascot__swish cat-mascot__swish--right" fill="none" stroke="#FFFFFF" stroke-width="2.5" stroke-linecap="round">
                <path d="M175 145L166 138M178 154L169 150M170 160L164 155" />
            </g>

            <g class="cat-mascot__hearts" fill="#5D3CB8">
                <path class="cat-mascot__heart cat-mascot__heart--one" d="M31 67C29 63 22 64 22 70C22 76 31 81 31 81C31 81 40 76 40 70C40 64 33 63 31 67Z" />
                <path class="cat-mascot__heart cat-mascot__heart--two" d="M190 60C188 56 181 57 181 63C181 69 190 74 190 74C190 74 199 69 199 63C199 57 192 56 190 60Z" />
                <path class="cat-mascot__heart cat-mascot__heart--three" d="M199 101C197 97 190 98 190 104C190 110 199 115 199 115C199 115 208 110 208 104C208 98 201 97 199 101Z" fill="#724FD6" />
                <path class="cat-mascot__pop-heart" d="M161 44C159 40 152 41 152 47C152 53 161 58 161 58C161 58 170 53 170 47C170 41 163 40 161 44Z" />
            </g>
        </g>
        </svg>
        <span class="cat-mascot__meow" role="status" aria-live="polite"></span>
        <span class="cat-mascot__mood-bubble" aria-hidden="true">...</span>
    </div>
</div>
