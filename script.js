// class Person {
//     constructor(name) {
//         this.name = name;
//         this.health = 100;
//     }

//     isAlive() {
//         return this.health > 0;
//     }

//     takeDamage(damage) {
//         this.health -= damage;
//         if (this.health < 0) this.health = 0;
//     }
// }

// class Villager extends Person {}

// class Warrior extends Person {
//     attack(target) {
//         if (this.isAlive() && target.isAlive()) {
//             console.log(`${this.name} атакует ${target.name} и наносит 10 урона.`);
//             target.takeDamage(10);
//         }
//     }
// }

// class Healer extends Person {
//     heal(target) {
//         if (this.isAlive() && target.isAlive() && target.health < 100) {
//             target.health += 5;
//             if (target.health > 100) target.health = 100;
//             console.log(`${this.name} лечит ${target.name} и восстанавливает 5 здоровья.`);
//         }
//     }
// }

// class Settlement {
//     constructor(name, residents) {
//         this.name = name;
//         this.residents = residents;
//     }

//     getAliveResidents() {
//         return this.residents.filter(r => r.isAlive());
//     }
// }

// const settlement1 = new Settlement('Селение 1', [
//     new Villager('Житель1'),
//     new Warrior('Воин1'),
//     new Healer('Лекарь1')
// ]);

// const settlement2 = new Settlement('Селение 2', [
//     new Villager('Житель2'),
//     new Warrior('Воин2'),
//     new Healer('Лекарь2')
// ]);

// let round = 1;

// while (true) {
//     const attackerSide = Math.random() < 0.5 ? settlement1 : settlement2;
//     const defenderSide = attackerSide === settlement1 ? settlement2 : settlement1;

//     const attackers = attackerSide.getAliveResidents().filter(r => r instanceof Warrior);
//     const defenders = defenderSide.getAliveResidents();

//     if (attackers.length === 0)  {
//         console.log(`${attackerSide.name}потеряли своих воинов и жителей`)
//         break;
//     } else {
//         console.log(`${defenderSide.name}потеряли своих воинов и жителей`)
        
//     }

//     const attacker = attackers[Math.floor(Math.random() * attackers.length)];
//     const defender = defenders[Math.floor(Math.random() * defenders.length)];

//     attacker.attack(defender);

//     for (const healer of attackerSide.residents.filter(r => r instanceof Healer && r.isAlive())) {
//         for (const resident of attackerSide.residents) {
//             if (resident.isAlive() && resident.health < 100 && resident !== healer) {
//                 healer.heal(resident);
//             }
//         }
//     }
    

//     console.log(`${settlement1.name}`);
//     settlement1.residents.forEach(r => 
//         console.log(`  ${r.name} - здоровье: ${r.health} (${r.isAlive() ? 'жив' : 'мертв'})`)
//     );
//     console.log(`${settlement2.name}`);
//     settlement2.residents.forEach(r => 
//         console.log(`  ${r.name} - здоровье: ${r.health} (${r.isAlive() ? 'жив' : 'мертв'})`)
//     );
//     const aliveSettlement1 = settlement1.getAliveResidents().length;
//     const aliveSettlement2 = settlement2.getAliveResidents().length;

//     if (aliveSettlement1 === 0 || aliveSettlement2 === 0) {
//         const winner = aliveSettlement1 > 0 ? settlement1.name : settlement2.name;
//         console.log(`Победитель: ${winner}`);
//         break;
//     }

// }

// async function fetchData() {
// 	// prepar
// 	const param1 = '#param1'
// 	const param2 = '#param2'

// 	let url = `http://localhost/myserver/?param1=${param1.value}&param2=${param2.value}`
// 	let response = await fetch(url, {
// 		method: 'GET',
// 		headers: { Accept: 'application/json' },
// 	})


// let param = await response.json()

// for(let key in param){
//     if(param.hasOwnProperty(key)) {
//         const par = document.querySelector('.block')
//         const newDiv = document.createElement('div')
//         newDiv.className = 'block_inner'
//         output_str = param[key].name + param[key].surname + param[key].ote + param[key].data
//         newDiv.innerHTML = output_str

//         par.appendChild(newDiv)
//     }
// }
// }

// document.addEventListener('DOMContentLoaded', function(){
//     fetchData()
// })



async function fetchData(nickname, password) {
	let url = `http://localhost/myserver/?nickname=${nickname}&password=${password}`
	let response = await fetch(url, {
		method: 'GET',
		headers: { Accept: 'application/json' },
	})

	//let param = await response.json()
	//console.log(param)
}

function get_data_form() {
	//const forms = document.querySelectorAll('#form_reg')
	const btn_reg = document.querySelector('#btn_reg')
	btn_reg.addEventListener('click', event => {
		// валидация элементов

		const exp = /[a-z]/
		const nickname = document.querySelector('#nickname').value
		const password = document.querySelector('#exampleInputPassword1').value

		d = { nickname: nickname }
		if (exp.test(nickname) && exp.test(password)) {
			console.log('Истино')
			//d_to_server = JSON.stringify(d)
			//console.log(d_to_server)
			fetchData(nickname, password)
		} else {
			console.log('Ложно')
		}

		event.preventDefault()
	})
}

document.addEventListener('DOMContentLoaded', function () {
	get_data_form()
})
