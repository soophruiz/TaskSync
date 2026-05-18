console.log("TaskSync iniciado com sucesso!");

const cards = document.querySelectorAll('.card');

cards.forEach((card, index) => {

    card.style.opacity = '0';
    card.style.transform = 'translateY(20px)';

    setTimeout(() => {

        card.style.transition = '0.5s';

        card.style.opacity = '1';
        card.style.transform = 'translateY(0px)';

    }, index * 100);

});


const botoesExcluir = document.querySelectorAll('.btn-excluir');

botoesExcluir.forEach(botao => {

    botao.addEventListener('click', (event) => {

        const confirmar = confirm(
            'Deseja realmente excluir esta tarefa?'
        );

        if(!confirmar){
            event.preventDefault();
        }

    });

});


const colunas = document.querySelectorAll('.coluna');

colunas.forEach(coluna => {

    const total = coluna.querySelectorAll('.card').length;

    const titulo = coluna.querySelector('h2');

    titulo.innerHTML += ` (${total})`;

});


cards.forEach(card => {

    card.addEventListener('mousemove', (e) => {

        const rect = card.getBoundingClientRect();

        const x = e.clientX - rect.left;
        const y = e.clientY - rect.top;

        card.style.background = `
        radial-gradient(
            circle at ${x}px ${y}px,
            rgba(244,114,182,0.08),
            white 60%
        )`;

    });

    card.addEventListener('mouseleave', () => {

        card.style.background = 'white';

    });

});


const params = new URLSearchParams(window.location.search);

if(params.get('sucesso')){

    const alerta = document.createElement('div');

    alerta.innerText =
    'Operação realizada com sucesso!';

    alerta.style.position = 'fixed';
    alerta.style.top = '20px';
    alerta.style.right = '20px';
    alerta.style.padding = '16px 22px';
    alerta.style.borderRadius = '18px';
    alerta.style.background = '#ec4899';
    alerta.style.color = 'white';
    alerta.style.fontWeight = '600';
    alerta.style.boxShadow =
    '0 10px 25px rgba(0,0,0,0.15)';
    alerta.style.zIndex = '9999';

    document.body.appendChild(alerta);

    setTimeout(() => {

        alerta.style.transition = '0.5s';
        alerta.style.opacity = '0';

        setTimeout(() => {

            alerta.remove();

        }, 500);

    }, 2500);

}


const topbar = document.querySelector('.topbar');

const relogio = document.createElement('div');

relogio.style.fontWeight = '600';
relogio.style.color = '#be185d';

setInterval(() => {

    const agora = new Date();

    relogio.innerHTML =
    agora.toLocaleTimeString('pt-BR');

}, 1000);

if(topbar){
    topbar.appendChild(relogio);
}