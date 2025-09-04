//La constante cypress, es una constante que se utiliza para importar la librería de cypress
//const cypress = require('cypress')

//Describe, ayuda a drescribir el conjunto de pruebas que se van a realizar
describe('My First Test', function () {

    //it, ayuda a describir una prueba en específico (un caso de prueba)
    it('Verify Title-Positive Tets', function () {

        //cy, es una constante que se utiliza para importar la librería de cypress
        //visit, es una funcion que se utiliza para visitar una página web
        cy.visit('https://opensource-demo.orangehrmlive.com/')

        //title, es una función que se utiliza para obtener el título de la página web
        //should, es una función que se utiliza para comparar el valor obtenido con el valor esperado
        //eq, es una función que se utiliza para comparar si dos valores son iguales
        //en resumen, la prueba verifica si el título de la página web es igual a "OrangeHRM"
        cy.title().should('eq', 'OrangeHRM')
    })

    it('verify Title-Negative Test', function () {
        cy.visit('https://opensource-demo.orangehrmlive.com/')
        cy.title().should('eq', 'OrangeHRM123')
    })
})