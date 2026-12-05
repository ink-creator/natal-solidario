        <svg class="art-svg" id="hero-tree-svg" viewBox="0 0 500 540" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
          <defs>
            <!-- Gradiente da cúpula de vidro -->
            <radialGradient id="domeGlass" cx="45%" cy="35%" r="60%">
              <stop offset="0%" stop-color="#FFFFFF" stop-opacity="0.72"/>
              <stop offset="55%" stop-color="#FBF6EA" stop-opacity="0.35"/>
              <stop offset="88%" stop-color="#E7D3AC" stop-opacity="0.28"/>
              <stop offset="100%" stop-color="#C8A568" stop-opacity="0.5"/>
            </radialGradient>

            <!-- Reflexo especular do vidro -->
            <linearGradient id="glassHighlight" x1="0%" y1="0%" x2="100%" y2="100%">
              <stop offset="0%" stop-color="#FFFFFF" stop-opacity="0.8"/>
              <stop offset="50%" stop-color="#FFFFFF" stop-opacity="0.1"/>
              <stop offset="100%" stop-color="#FFFFFF" stop-opacity="0"/>
            </linearGradient>

            <!-- Gradiente dourado da estrela e detalhes -->
            <linearGradient id="goldFill" x1="0%" y1="0%" x2="100%" y2="100%">
              <stop offset="0%" stop-color="#F5DF9E"/>
              <stop offset="50%" stop-color="#D4AF6A"/>
              <stop offset="100%" stop-color="#A67E38"/>
            </linearGradient>

            <!-- Gradiente das camadas da árvore -->
            <linearGradient id="treeTier" x1="0%" y1="0%" x2="0%" y2="100%">
              <stop offset="0%" stop-color="#FBF7EE"/>
              <stop offset="70%" stop-color="#EDE0C7"/>
              <stop offset="100%" stop-color="#D7C19B"/>
            </linearGradient>

            <!-- Gradiente vermelho bordô -->
            <linearGradient id="bordeauxFill" x1="0%" y1="0%" x2="100%" y2="100%">
              <stop offset="0%" stop-color="#912424"/>
              <stop offset="100%" stop-color="#681414"/>
            </linearGradient>

            <!-- Sombra suave na base -->
            <radialGradient id="floorShadow" cx="50%" cy="50%" r="50%">
              <stop offset="0%" stop-color="#8C6B32" stop-opacity="0.28"/>
              <stop offset="100%" stop-color="#8C6B32" stop-opacity="0"/>
            </radialGradient>

            <!-- Símbolo de Floco de Neve Detalhado -->
            <g id="snowflake-detailed">
              <g stroke="currentColor" stroke-width="1.35" stroke-linecap="round">
                <line x1="0" y1="-18" x2="0" y2="18"/>
                <line x1="-15.6" y1="-9" x2="15.6" y2="9"/>
                <line x1="-15.6" y1="9" x2="15.6" y2="-9"/>
                <!-- Ramificações -->
                <polyline points="-4,-12 0,-8 4,-12" fill="none"/>
                <polyline points="-4,12 0,8 4,12" fill="none"/>
                <polyline points="-12.4,-2.5 -7,-4 -8.4,-9.5" fill="none"/>
                <polyline points="12.4,2.5 7,4 8.4,9.5" fill="none"/>
                <polyline points="-12.4,2.5 -7,4 -8.4,9.5" fill="none"/>
                <polyline points="12.4,-2.5 7,-4 8.4,-9.5" fill="none"/>
                <circle cx="0" cy="0" r="2.2" fill="none"/>
              </g>
            </g>

            <!-- Símbolo de Floco de Neve Simples -->
            <g id="snowflake-small">
              <g stroke="currentColor" stroke-width="1.15" stroke-linecap="round">
                <line x1="0" y1="-10" x2="0" y2="10"/>
                <line x1="-8.6" y1="-5" x2="8.6" y2="5"/>
                <line x1="-8.6" y1="5" x2="8.6" y2="-5"/>
                <circle cx="0" cy="0" r="1.5" fill="currentColor"/>
              </g>
            </g>
          </defs>

          <!-- =========================================================
               1. FLOCOS DE NEVE E PONTOS DE BRILHO AO FUNDO
               ========================================================= -->
          <g class="hero-reveal">
          <g class="tree-scenery">
          <g class="text-gold opacity-80">
            <use href="#snowflake-detailed" transform="translate(46, 38) scale(1.05)"/>
            <use href="#snowflake-detailed" transform="translate(454, 42) scale(1.05)"/>
            <use href="#snowflake-detailed" transform="translate(192, 76) scale(0.68)"/>
            <use href="#snowflake-small" transform="translate(106, 44)"/>
            <use href="#snowflake-small" transform="translate(392, 46)"/>
            <use href="#snowflake-small" transform="translate(36, 108)"/>
            <use href="#snowflake-small" transform="translate(132, 232)"/>
            <use href="#snowflake-small" transform="translate(74, 304) scale(1.25)"/>
            <use href="#snowflake-small" transform="translate(340, 242)"/>
            <use href="#snowflake-detailed" transform="translate(450, 446) scale(0.95)"/>
          </g>

          <g class="text-bordeaux opacity-85">
            <use href="#snowflake-detailed" transform="translate(245, 22) scale(0.65)"/>
            <use href="#snowflake-detailed" transform="translate(328, 36) scale(1.05)"/>
            <use href="#snowflake-detailed" transform="translate(48, 250) scale(0.95)"/>
            <use href="#snowflake-detailed" transform="translate(464, 254) scale(0.98)"/>
            <use href="#snowflake-small" transform="translate(452, 148)"/>
            <use href="#snowflake-small" transform="translate(102, 212)"/>
            <use href="#snowflake-small" transform="translate(405, 212)"/>
            <use href="#snowflake-detailed" transform="translate(34, 462) scale(0.8)"/>
          </g>

          <!-- Pequenos pontos luminosos espalhados -->
          <g fill="#FFFFFF" opacity="0.85">
            <circle cx="88" cy="84" r="1.8" class="light-twinkle-1"/>
            <circle cx="164" cy="40" r="1.5" class="light-twinkle-2"/>
            <circle cx="288" cy="64" r="1.8" class="light-twinkle-3"/>
            <circle cx="418" cy="96" r="1.6" class="light-twinkle-1"/>
            <circle cx="64" cy="184" r="1.8" class="light-twinkle-2"/>
            <circle cx="436" cy="340" r="1.7" class="light-twinkle-3"/>
            <circle cx="42" cy="368" r="1.6" class="light-twinkle-1"/>
          </g>

          <!-- =========================================================
               2. PRESENTES FLUTUANTES NO TOPO ESQUERDO
               ========================================================= -->
          <g transform="translate(72, 102)" class="float-subtle">
            <!-- Caixa superior (bege/creme) -->
            <g transform="translate(26, 0)">
              <rect x="0" y="10" width="38" height="28" rx="2" fill="#FBF7EE" stroke="#9B7B43" stroke-width="1"/>
              <rect x="-2" y="7" width="42" height="5" rx="1" fill="#F3E7CE" stroke="#9B7B43" stroke-width="1"/>
              <rect x="16" y="7" width="6" height="31" fill="#C9A25B"/>
              <!-- Laço -->
              <path d="M19,7 C12,-2 6,2 14,7 M19,7 C26,-2 32,2 24,7" fill="none" stroke="#9B7B43" stroke-width="1.3"/>
            </g>
            <!-- Caixa esquerda média (dourada com laço bordô) -->
            <g transform="translate(4, 26)">
              <rect x="0" y="8" width="36" height="28" rx="2" fill="#D5B475" stroke="#8A6932" stroke-width="1"/>
              <rect x="-2" y="5" width="40" height="5" rx="1" fill="#E3C78F" stroke="#8A6932" stroke-width="1"/>
              <rect x="15" y="5" width="6" height="31" fill="#7A1C1C"/>
              <path d="M18,5 C11,-3 5,1 13,5 M18,5 C25,-3 31,1 23,5" fill="none" stroke="#7A1C1C" stroke-width="1.4"/>
            </g>
            <!-- Caixa base esquerda (branca) -->
            <g transform="translate(0, 54)">
              <rect x="0" y="5" width="44" height="24" rx="2" fill="#FCF9F2" stroke="#9B7B43" stroke-width="1"/>
              <rect x="-2" y="2" width="48" height="5" rx="1" fill="#F2E6CE" stroke="#9B7B43" stroke-width="1"/>
              <rect x="19" y="2" width="6" height="27" fill="#D5B475"/>
            </g>
            <!-- Caixa direita (bordô com laço dourado) -->
            <g transform="translate(42, 42)">
              <rect x="0" y="8" width="36" height="33" rx="2" fill="url(#bordeauxFill)" stroke="#581111" stroke-width="1"/>
              <rect x="-2" y="5" width="40" height="5" rx="1" fill="#8E2222" stroke="#581111" stroke-width="1"/>
              <rect x="15" y="5" width="6" height="36" fill="#DFBE7D"/>
              <path d="M18,5 C11,-3 5,1 13,5 M18,5 C25,-3 31,1 23,5" fill="none" stroke="#B69254" stroke-width="1.4"/>
            </g>
          </g>

          <!-- =========================================================
               3. CENA DE RENAS E PINHEIROS NO TOPO DIREITO
               ========================================================= -->
          <g transform="translate(302, 114)">
            <!-- Linha do chão nevado -->
            <path d="M0,62 Q48,59 98,62" fill="none" stroke="#8A6932" stroke-width="1" stroke-linecap="round"/>

            <!-- Pinheiros delicados ao fundo -->
            <g fill="none" stroke="#7D6238" stroke-width="1" stroke-linejoin="round">
              <!-- Pinheiro 1 -->
              <path d="M36,61 L36,54 M26,54 L36,36 L46,54 Z M28,42 L36,25 L44,42 Z M30,30 L36,16 L42,30 Z" fill="#EFE3CC"/>
              <!-- Pinheiro 2 -->
              <path d="M55,61 L55,54 M44,54 L55,33 L66,54 Z M46,40 L55,21 L64,40 Z M49,27 L55,11 L61,27 Z" fill="#EFE3CC"/>
              <!-- Pinheiro 3 (menor) -->
              <path d="M72,61 L72,55 M64,55 L72,40 L80,55 Z M66,44 L72,30 L78,44 Z" fill="#EFE3CC"/>
            </g>
            <!-- Pinheiro bordô à direita -->
            <g transform="translate(88, 28)">
              <rect x="6" y="28" width="3" height="6" fill="#5C3D28"/>
              <polygon points="7.5,2 0,14 15,14" fill="#7A1C1C"/>
              <polygon points="7.5,8 -1,21 16,21" fill="#7A1C1C"/>
              <polygon points="7.5,15 -2,29 17,29" fill="#7A1C1C"/>
            </g>

            <!-- Rena 1 (Esquerda) -->
            <g transform="translate(10, 34)" stroke="#6B4E2E" stroke-width="1.15" fill="#F6EEDC" stroke-linecap="round" stroke-linejoin="round">
              <!-- Corpo e pernas -->
              <path d="M6,14 L18,14 L20,27 M16,14 L15,27 M8,14 L7,27 M6,14 L4,27"/>
              <ellipse cx="12" cy="13" rx="7" ry="3.8"/>
              <!-- Pescoço e cabeça -->
              <path d="M17,11 L21,5 L25,6 L23,9 L19,13"/>
              <!-- Galhadas -->
              <path d="M21,5 L20,0 M20,2 L18,1 M22,5 L24,0 M23,2 L25,1" fill="none" stroke-width="0.9"/>
            </g>

            <!-- Rena 2 (Centro) -->
            <g transform="translate(38, 36)" stroke="#6B4E2E" stroke-width="1.15" fill="#F6EEDC" stroke-linecap="round" stroke-linejoin="round">
              <path d="M5,13 L16,13 L18,25 M14,13 L13,25 M7,13 L6,25 M5,13 L3,25"/>
              <ellipse cx="10.5" cy="12" rx="6.2" ry="3.4"/>
              <path d="M15,10 L18,5 L22,6 L20,8.5 L16,12"/>
              <path d="M18,5 L17,1 M19.5,5 L21,1" fill="none" stroke-width="0.9"/>
            </g>

            <!-- Rena 3 (Direita) -->
            <g transform="translate(61, 35)" stroke="#6B4E2E" stroke-width="1.15" fill="#F6EEDC" stroke-linecap="round" stroke-linejoin="round">
              <path d="M5,13 L16,13 L17,26 M13,13 L12,26 M7,13 L6,26 M5,13 L4,26"/>
              <ellipse cx="10.5" cy="12" rx="6.5" ry="3.5"/>
              <path d="M6,10 L3,5 L-1,6 L1,8.5 L5,12"/>
              <path d="M3,5 L4,0 M2,5 L0,1" fill="none" stroke-width="0.9"/>
            </g>
          </g>

          <!-- =========================================================
               4. CÚPULA DE VIDRO E ÁRVORE DE NATAL CENTRAL
               ========================================================= -->
          <!-- Sombra no solo -->
          <ellipse cx="250" cy="482" rx="195" ry="22" fill="url(#floorShadow)"/>

          <!-- Fundo da Cúpula de Vidro -->
          <path d="M136,442 L136,296 A114,114 0 0,1 364,296 L364,442 Z" fill="url(#domeGlass)" stroke="#C6A467" stroke-width="1.5"/>

          <!-- Reflexos internos do vidro -->
          <path d="M152,430 L152,298 A98,98 0 0,1 228,204" fill="none" stroke="url(#glassHighlight)" stroke-width="6" stroke-linecap="round"/>
          <path d="M348,430 L348,302 A98,98 0 0,0 322,235" fill="none" stroke="#FFFFFF" stroke-opacity="0.35" stroke-width="2.5" stroke-linecap="round"/>

          <!-- Estrelinhas internas flutuando na redoma -->
          <g fill="#D4AF6A">
            <path d="M174,284 L176,289 L181,291 L176,293 L174,298 L172,293 L167,291 L172,289 Z" class="light-twinkle-1"/>
            <path d="M326,316 L328,321 L333,323 L328,325 L326,330 L324,325 L319,323 L324,321 Z" class="light-twinkle-2"/>
            <circle cx="185" cy="342" r="2" class="light-twinkle-3"/>
            <circle cx="318" cy="272" r="2" class="light-twinkle-1"/>
            <circle cx="195" cy="245" r="1.5" opacity="0.7"/>
            <circle cx="305" cy="355" r="1.8" opacity="0.7"/>
          </g>

          <!-- ÁRVORE DE NATAL DENTRO DA CÚPULA -->
          </g>

          <g id="christmas-tree">
            <!-- Tronco -->
            <rect x="242" y="405" width="16" height="22" fill="#6E472B"/>

            <!-- Vaso Vermelho Bordô na Base -->
            <g transform="translate(216, 422)">
              <!-- Borda superior do vaso -->
              <rect x="-3" y="0" width="74" height="7" rx="2" fill="#8F2222" stroke="#581111" stroke-width="1"/>
              <!-- Corpo trapezoidal do vaso -->
              <polygon points="2,7 66,7 59,36 9,36" fill="url(#bordeauxFill)" stroke="#581111" stroke-width="1"/>
              <!-- Laço dourado decorativo no vaso -->
              <g transform="translate(34, 21)" stroke="#E6C786" stroke-width="1.5" fill="none">
                <circle cx="0" cy="0" r="2.5" fill="#E6C786"/>
                <path d="M0,0 C-8,-7 -13,0 -2,1 M0,0 C8,-7 13,0 2,1"/>
                <path d="M-1,2 L-6,10 M1,2 L6,10"/>
              </g>
              <!-- Pequenos brilhos no vaso -->
              <circle cx="15" cy="16" r="1" fill="#E6C786" opacity="0.8"/>
              <circle cx="53" cy="16" r="1" fill="#E6C786" opacity="0.8"/>
              <circle cx="18" cy="28" r="1" fill="#E6C786" opacity="0.8"/>
              <circle cx="50" cy="28" r="1" fill="#E6C786" opacity="0.8"/>
            </g>

            <!-- Camada 4 (Base mais larga da árvore) -->
            <path d="M250,335 Q205,375 162,404 Q250,418 338,404 Q295,375 250,335 Z" fill="url(#treeTier)" stroke="#9B7B43" stroke-width="1.2" stroke-linejoin="round"/>

            <!-- Camada 3 -->
            <path d="M250,292 Q212,328 176,356 Q250,368 324,356 Q288,328 250,292 Z" fill="url(#treeTier)" stroke="#9B7B43" stroke-width="1.2" stroke-linejoin="round"/>

            <!-- Camada 2 -->
            <path d="M250,248 Q220,280 192,306 Q250,316 308,306 Q280,280 250,248 Z" fill="url(#treeTier)" stroke="#9B7B43" stroke-width="1.2" stroke-linejoin="round"/>

            <!-- Camada 1 (Topo) -->
            <path d="M250,198 Q228,230 208,256 Q250,264 292,256 Q272,230 250,198 Z" fill="url(#treeTier)" stroke="#9B7B43" stroke-width="1.2" stroke-linejoin="round"/>

            <!-- Fitas vermelhas bordô onduladas -->
            <path d="M214,248 Q250,260 286,248" fill="none" stroke="#8A1F1F" stroke-width="2" stroke-linecap="round"/>
            <path d="M196,298 Q250,313 304,298" fill="none" stroke="#8A1F1F" stroke-width="2.2" stroke-linecap="round"/>
            <path d="M180,348 Q250,366 320,348" fill="none" stroke="#8A1F1F" stroke-width="2.2" stroke-linecap="round"/>

            <!-- Guirlanda de Luzes Douradas Cintilantes -->
            <path d="M222,232 Q252,246 278,236" fill="none" stroke="#D4AF6A" stroke-width="1" opacity="0.8"/>
            <path d="M204,282 Q250,302 296,284" fill="none" stroke="#D4AF6A" stroke-width="1" opacity="0.8"/>
            <path d="M188,332 Q250,356 312,334" fill="none" stroke="#D4AF6A" stroke-width="1" opacity="0.8"/>
            <path d="M170,384 Q250,408 330,386" fill="none" stroke="#D4AF6A" stroke-width="1" opacity="0.8"/>

            <!-- Lâmpadas brilhantes -->
            <g fill="#FFF9E2">
              <circle cx="232" cy="238" r="2.6" class="light-twinkle-1"/>
              <circle cx="254" cy="242" r="2.8" class="light-twinkle-2"/>
              <circle cx="272" cy="238" r="2.4" class="light-twinkle-3"/>

              <circle cx="215" cy="288" r="2.8" class="light-twinkle-2"/>
              <circle cx="238" cy="294" r="3" class="light-twinkle-1"/>
              <circle cx="264" cy="294" r="2.8" class="light-twinkle-3"/>
              <circle cx="286" cy="288" r="2.6" class="light-twinkle-1"/>

              <circle cx="198" cy="338" r="3" class="light-twinkle-3"/>
              <circle cx="224" cy="346" r="3.2" class="light-twinkle-1"/>
              <circle cx="252" cy="349" r="3" class="light-twinkle-2"/>
              <circle cx="278" cy="346" r="3.2" class="light-twinkle-3"/>
              <circle cx="302" cy="338" r="2.8" class="light-twinkle-1"/>

              <circle cx="182" cy="389" r="3" class="light-twinkle-1"/>
              <circle cx="212" cy="397" r="3.2" class="light-twinkle-3"/>
              <circle cx="242" cy="401" r="3.2" class="light-twinkle-2"/>
              <circle cx="274" cy="400" r="3.2" class="light-twinkle-1"/>
              <circle cx="306" cy="394" r="3" class="light-twinkle-3"/>
              <circle cx="324" cy="388" r="2.6" class="light-twinkle-2"/>
            </g>

            <!-- Enfeites (Bolas vermelhas, douradas e floco) -->
            <circle cx="232" cy="272" r="4.5" fill="url(#bordeauxFill)" stroke="#581111" stroke-width="0.7"/>
            <circle cx="268" cy="276" r="4" fill="url(#goldFill)" stroke="#8A6932" stroke-width="0.7"/>
            <circle cx="222" cy="322" r="5" fill="url(#bordeauxFill)" stroke="#581111" stroke-width="0.7"/>
            <circle cx="254" cy="374" r="5.2" fill="url(#bordeauxFill)" stroke="#581111" stroke-width="0.7"/>
            <circle cx="292" cy="372" r="4.5" fill="url(#goldFill)" stroke="#8A6932" stroke-width="0.7"/>
            <g class="text-bordeaux" transform="translate(274, 324) scale(0.55)">
              <use href="#snowflake-detailed"/>
            </g>
          </g>

          <!-- Estrela Dourada no Ápice da Cúpula -->
          <g class="star-orbit-rotor">
            <g class="star-counter-rotor">
              <g class="star-glow top-star-group">
            <!-- Halo radiante -->
            <circle cx="250" cy="186" r="24" fill="#F5DF9E" opacity="0.32"/>
            <polygon points="250,164 256,179 272,180 260,190 264,206 250,197 236,206 240,190 228,180 244,179" fill="url(#goldFill)" stroke="#8C6B32" stroke-width="1.1" stroke-linejoin="round"/>
            <polygon points="250,171 253,181 263,182 255,188 258,198 250,192 242,198 245,188 237,182 247,181" fill="#FFF8E6" opacity="0.7"/>
          </g>

          <!-- =========================================================
               5. LANTERNA NATALINA À DIREITA
               ========================================================= -->
              </g>
            </g>
          </g>

          <g class="tree-scenery">
          <g transform="translate(384, 290)">
            <!-- Argola superior -->
            <circle cx="18" cy="6" r="5" fill="none" stroke="#7A1C1C" stroke-width="1.6"/>
            <!-- Topo abobadado -->
            <path d="M8,18 Q18,8 28,18 Z" fill="#7A1C1C" stroke="#581111" stroke-width="1"/>
            <rect x="5" y="18" width="26" height="3.5" rx="1" fill="#8F2222" stroke="#581111" stroke-width="0.9"/>
            <!-- Corpo de vidro iluminado -->
            <rect x="8" y="21.5" width="20" height="28" fill="#FFF6D6" stroke="#7A1C1C" stroke-width="1.3"/>
            <!-- Grades diagonais da lanterna -->
            <line x1="8" y1="21.5" x2="28" y2="49.5" stroke="#7A1C1C" stroke-width="0.9"/>
            <line x1="28" y1="21.5" x2="8" y2="49.5" stroke="#7A1C1C" stroke-width="0.9"/>
            <!-- Chama da vela -->
            <ellipse cx="18" cy="39" rx="3" ry="5" fill="#F2B84B" class="light-twinkle-1"/>
            <rect x="15.5" y="43" width="5" height="6.5" fill="#FBF7EE"/>
            <!-- Base da lanterna -->
            <rect x="5" y="49.5" width="26" height="4" rx="1" fill="#7A1C1C" stroke="#581111" stroke-width="0.9"/>
            <path d="M8,53.5 L28,53.5 L25,57 L11,57 Z" fill="#581111"/>
          </g>

          <!-- =========================================================
               6. PRESENTES, BOLAS DE NATAL E CARRETEL NA BASE
               ========================================================= -->
          <!-- Pilha de Presentes à Esquerda da Base -->
          <g transform="translate(88, 368)">
            <!-- Caixa Dourada Alta (Atrás) -->
            <g transform="translate(16, 0)">
              <rect x="0" y="10" width="44" height="46" rx="2" fill="#D5B475" stroke="#8A6932" stroke-width="1.1"/>
              <rect x="-2" y="6" width="48" height="6" rx="1" fill="#E3C78F" stroke="#8A6932" stroke-width="1.1"/>
              <rect x="18" y="6" width="8" height="50" fill="#7A1C1C"/>
              <path d="M22,6 C13,-5 5,1 16,6 M22,6 C31,-5 39,1 28,6" fill="none" stroke="#7A1C1C" stroke-width="1.6"/>
            </g>

            <!-- Caixa Branca Grande (Esquerda Frente) -->
            <g transform="translate(0, 48)">
              <rect x="0" y="6" width="52" height="44" rx="2" fill="#FCF9F2" stroke="#9B7B43" stroke-width="1.1"/>
              <rect x="-2" y="2" width="56" height="6" rx="1" fill="#F2E6CE" stroke="#9B7B43" stroke-width="1.1"/>
              <rect x="22" y="2" width="7" height="48" fill="#D5B475"/>
            </g>

            <!-- Caixa Branca Média (Direita Frente) -->
            <g transform="translate(76, 48)">
              <rect x="0" y="6" width="52" height="44" rx="2" fill="#FCF9F2" stroke="#9B7B43" stroke-width="1.1"/>
              <rect x="-2" y="2" width="56" height="6" rx="1" fill="#F2E6CE" stroke="#9B7B43" stroke-width="1.1"/>
              <rect x="22" y="2" width="7" height="48" fill="#7A1C1C"/>
            </g>

            <!-- Caixa Bordô Central -->
            <g transform="translate(36, 56)">
              <rect x="0" y="8" width="46" height="36" rx="2" fill="url(#bordeauxFill)" stroke="#581111" stroke-width="1.1"/>
              <rect x="-2" y="4" width="50" height="6" rx="1" fill="#8F2222" stroke="#581111" stroke-width="1.1"/>
              <rect x="19" y="4" width="7" height="40" fill="#DFBE7D"/>
              <path d="M22.5,4 C14,-5 7,0 17,4 M22.5,4 C31,-5 38,0 28,4" fill="none" stroke="#B69254" stroke-width="1.5"/>
            </g>

            <!-- Caixinha Branca Pequena na Frente -->
            <g transform="translate(70, 72)">
              <rect x="0" y="6" width="32" height="22" rx="1.5" fill="#FFFDF8" stroke="#9B7B43" stroke-width="1"/>
              <rect x="-1.5" y="3" width="35" height="4.5" rx="1" fill="#F2E6CE" stroke="#9B7B43" stroke-width="1"/>
              <rect x="13.5" y="3" width="5" height="25" fill="#D5B475"/>
              <path d="M16,3 C11,-3 6,0 12,3 M16,3 C21,-3 26,0 20,3" fill="none" stroke="#9B7B43" stroke-width="1.2"/>
            </g>
          </g>

          <!-- Presente Bordô, Bolas de Natal e Carretel à Direita da Base -->
          <g transform="translate(286, 412)">
            <!-- Caixa Bordô Média -->
            <g transform="translate(0, 8)">
              <rect x="0" y="8" width="66" height="36" rx="2" fill="url(#bordeauxFill)" stroke="#581111" stroke-width="1.1"/>
              <rect x="-2" y="4" width="70" height="6" rx="1" fill="#8F2222" stroke="#581111" stroke-width="1.1"/>
              <rect x="29" y="4" width="8" height="40" fill="#DFBE7D"/>
              <path d="M33,4 C23,-6 15,0 26,4 M33,4 C43,-6 51,0 40,4" fill="none" stroke="#B69254" stroke-width="1.6"/>
            </g>

            <!-- Bola de Natal Dourada -->
            <g transform="translate(22, 46)">
              <rect x="-2.5" y="-12" width="5" height="3" fill="#8A6932"/>
              <circle cx="0" cy="0" r="10" fill="url(#goldFill)" stroke="#8A6932" stroke-width="1"/>
              <path d="M-9,-2 Q0,3 9,-2" fill="none" stroke="#FFF8E6" stroke-width="1" opacity="0.7"/>
            </g>

            <!-- Bola de Natal Bordô Decorada -->
            <g transform="translate(44, 48)">
              <rect x="-2.5" y="-13" width="5" height="3" fill="#8A6932"/>
              <circle cx="0" cy="0" r="11" fill="url(#bordeauxFill)" stroke="#581111" stroke-width="1"/>
              <circle cx="-3" cy="-3" r="1.2" fill="#E6C786"/>
              <circle cx="4" cy="2" r="1.2" fill="#E6C786"/>
              <circle cx="-2" cy="5" r="1" fill="#E6C786"/>
            </g>

            <!-- Bola de Natal Creme/Dourada -->
            <g transform="translate(66, 46)">
              <rect x="-2.5" y="-12" width="5" height="3" fill="#8A6932"/>
              <circle cx="0" cy="0" r="10" fill="#F3E6CC" stroke="#9B7B43" stroke-width="1"/>
              <path d="M-4,-4 L4,4 M4,-4 L-4,4" stroke="#B69254" stroke-width="1"/>
            </g>

            <!-- Carretel de Fita Dourada -->
            <g transform="translate(86, 16)">
              <!-- Fita desenrolando no chão -->
              <path d="M22,34 Q36,36 44,30 Q52,25 60,34 L54,40 Q46,34 38,39 Q28,43 16,40 Z" fill="#DFBE7D" stroke="#8A6932" stroke-width="0.9"/>
              <!-- Base do carretel -->
              <ellipse cx="14" cy="36" rx="14" ry="4" fill="#F7EFE0" stroke="#8A6932" stroke-width="1"/>
              <!-- Corpo enrolado -->
              <rect x="4" y="8" width="20" height="28" fill="#D5B475" stroke="#8A6932" stroke-width="1"/>
              <line x1="4" y1="15" x2="24" y2="15" stroke="#B69254" stroke-width="0.8"/>
              <line x1="4" y1="22" x2="24" y2="22" stroke="#B69254" stroke-width="0.8"/>
              <line x1="4" y1="29" x2="24" y2="29" stroke="#B69254" stroke-width="0.8"/>
              <!-- Topo do carretel -->
              <ellipse cx="14" cy="8" rx="14" ry="4" fill="#FCF9F2" stroke="#8A6932" stroke-width="1"/>
              <ellipse cx="14" cy="8" rx="4" ry="1.3" fill="#8A6932"/>
            </g>
          </g>
          </g>
          </g>
        </svg>
