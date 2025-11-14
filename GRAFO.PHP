<?php
class Grafo{

    private $adyacencia = [];

    public function agregarArista($vertice1, $vertice2) {
        if (!isset($this->adyacencia[$vertice1])) {
            $this->adyacencia[$vertice1] = [];
        }
        if (!isset($this->adyacencia[$vertice2])) {
            $this->adyacencia[$vertice2] = [];
        }
        $this->adyacencia[$vertice1][] = $vertice2;
        $this->adyacencia[$vertice2][] = $vertice1;
    }

    public function mostrarGrafo() {
        echo "<h3>representacion del grafo:</h3>";
        foreach ($this->adyacencia as $vertice => $vecinos) {
            echo $vertice . " + " . implode(",", $vecinos) . "<br>";
        }
    }

    public function bfs($inicio) {
        $visitados = [];
        $cola = [];
        
        array_push($cola, $inicio);
        $visitados[$inicio] = true;

        echo "<h3>recorrido BFS desde $inicio:</h3>";
        
        while (!empty($cola)) {
            $vertice = array_shift($cola);
            echo $vertice . " ";

            foreach ($this->adyacencia[$vertice] as $vecino) {
                if (!isset($visitados[$vecino])) {
                    $visitados[$vecino] = true;
                    array_push($cola, $vecino);
                }
            }
        }
    }
}

$grafo = new Grafo();
$grafo->agregarArista("A","B");
$grafo->agregarArista("A","C");
$grafo->agregarArista("B","C");
$grafo->agregarArista("C","D");
$grafo->agregarArista("C","E");

$grafo->mostrarGrafo();
$grafo->bfs("A");

?>
