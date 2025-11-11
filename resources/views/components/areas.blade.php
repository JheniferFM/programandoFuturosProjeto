{{-- resources/views/components/areas.blade.php --}}
<div id="areas" class="areas-section">
    <style>
        .areas-section {
            padding: 4rem 2rem;
            max-width: 1200px;
            margin: auto;
        }

        .areas-section h1 {
            font-family: 'Orbitron', sans-serif;
            font-size: 2.5rem;
            color: #f0f0f0; /* heading-color */
            text-align: center;
            margin-bottom: 2rem;
        }

        .areas-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
        }

        .area-card {
            background-color: #0A0A0A; /* card-background (near black) */
            border: 1px solid #1A1A1A; /* dark border to match black */
            border-radius: 15px;
            padding: 2rem;
            display: flex;
            flex-direction: column;
            align-items: center;
            transition: transform 0.3s ease, border-color 0.3s ease;
            cursor: pointer;
        }

        .area-card:hover {
            transform: translateY(-10px);
            border-color: #4CAF50; /* verde discreto */
            box-shadow: 0 10px 24px rgba(76,175,80,0.22);
        }

        .area-icon {
            font-size: 3rem;
            color: #4CAF50; /* verde discreto, não neon */
            margin-bottom: 1rem;
            background-color: rgba(76, 175, 80, 0.12);
            padding: 1rem;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            width: 80px;
            height: 80px;
            border: 1px solid #4CAF50;
        }

        .area-card h2 {
            font-family: 'Orbitron', sans-serif;
            font-size: 1.5rem;
            color: #f0f0f0;
            margin-bottom: 0.5rem;
            text-align: center;
        }

        .area-card p {
            font-size: 1rem;
            color: #e0e0e0;
            text-align: center;
        }

        .area-card.coming-soon {
            opacity: 0.7;
            filter: grayscale(80%);
            position: relative;
            border-color: #4CAF50; /* verde discreto */
        }

        .area-card.coming-soon:hover {
            transform: none;
            box-shadow: 0 8px 25px rgba(0,0,0,0.3);
            border-color: #4CAF50;
        }

        .area-soon-tag {
            background-color: #2E7D32; /* verde escuro discreto */
            color: #ffffff;
            padding: 0.4rem 0.8rem;
            border-radius: 15px;
            font-size: 0.8rem;
            font-weight: 700;
            position: absolute;
            bottom: 1rem;
            right: 1rem;
        }
        
        .trilha-button {
            display: inline-block;
            background-color: #4CAF50; /* verde discreto */
            color: #ffffff; /* texto branco para contraste */
            padding: 0.7rem 1.5rem;
            border-radius: 30px;
            text-decoration: none;
            font-weight: 700;
            font-size: 1rem;
            transition: all 0.3s ease;
            border: 2px solid #4CAF50;
            box-shadow: 0 4px 10px rgba(0,0,0,0.25);
            margin-top: 1.5rem;
        }
        
        .trilha-button:hover {
            background-color: #1B5E20; /* verde escuro não-neon */
            border-color: #1B5E20;
            color: #ffffff;
            transform: translateY(-3px);
        }
    </style>

    <h1>Áreas de Atuação</h1>

    <div class="areas-grid">
        <div class="area-card">
            <div class="area-icon"><i class="fas fa-code"></i></div>
            <h2>Desenvolvimento Front-end</h2>
            <p>Criação de interfaces com HTML, CSS e JavaScript.</p>
            <a href="/trilhas/frontend" class="trilha-button">Acessar Trilha</a>
        </div>

        <div class="area-card">
            <div class="area-icon"><i class="fas fa-server"></i></div>
            <h2>Desenvolvimento Back-end</h2>
            <p>Lógica de servidores, bancos de dados e APIs.</p>
            <a href="/trilhas/backend" class="trilha-button">Acessar Trilha</a>
        </div>

        <div class="area-card coming-soon">
            <div class="area-icon"><i class="fas fa-mobile-alt"></i></div>
            <h2>Desenvolvimento Mobile</h2>
            <p>Criação de aplicativos para smartphones e tablets.</p>
            <span class="area-soon-tag">Em Breve</span>
        </div>
        <div class="area-card coming-soon">
            <div class="area-icon"><i class="fas fa-database"></i></div>
            <h2>Ciência de Dados</h2>
            <p>Análise e interpretação de dados complexos.</p>
            <span class="area-soon-tag">Em Breve</span>
        </div>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", () => {
        const cards = document.querySelectorAll(".area-card:not(.coming-soon)");
        cards.forEach(card => {
            card.addEventListener("click", () => {
                alert(`Você clicou na área: ${card.querySelector('h2').innerText}`);
            });
        });
    });
</script>
