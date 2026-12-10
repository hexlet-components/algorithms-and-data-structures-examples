import java.util.ArrayList;
import java.util.Arrays;
import java.util.List;

public class Main {
    public static void main(String[] args) {
        var inf = Double.POSITIVE_INFINITY;
        double[][] matrix = {
            {inf, 27, 43, 16, 30, 26},
            {7, inf, 16, 1, 30, 25},
            {20, 13, inf, 35, 5, 0},
            {21, 16, 25, inf, 18, 18},
            {12, 46, 27, 48, inf, 5},
            {23, 5, 5, 9, 5, inf},
        };

        var record = Little.little(matrix);
        System.out.println((int) record.bound); // 63

        var edges = new ArrayList<String>();
        for (var edge : record.route) {
            edges.add(edge[0] + "-" + edge[1]);
        }

        System.out.println(String.join(" ", edges)); // 0-3 1-0 4-5 2-4 3-2 5-1
    }
}

class Node {
    double[][] matrix;
    double bound;
    List<int[]> route;

    Node(double[][] matrix, double bound, List<int[]> route) {
        this.matrix = matrix;
        this.bound = bound;
        this.route = route;
    }

    public static double[][] cloneMatrix(double[][] matrix) {
        var clone = new double[matrix.length][];

        for (var row = 0; row < matrix.length; row++) {
            clone[row] = matrix[row].clone();
        }

        return clone;
    }

    public static double sumFinites(double[] values) {
        return Arrays.stream(values).filter(Double::isFinite).sum();
    }

    public static double[] rowMins(double[][] matrix) {
        var mins = new double[matrix.length];

        for (var row = 0; row < matrix.length; row++) {
            mins[row] = Arrays.stream(matrix[row]).min().getAsDouble();
        }

        return mins;
    }

    public static double[] columnMins(double[][] matrix) {
        var mins = new double[matrix.length];

        for (var column = 0; column < matrix.length; column++) {
            mins[column] = matrix[0][column];

            for (var row = 0; row < matrix.length; row++) {
                mins[column] = Math.min(mins[column], matrix[row][column]);
            }
        }

        return mins;
    }

    public static void reduceRows(double[][] matrix, double[] mins) {
        for (var row = 0; row < matrix.length; row++) {
            if (!Double.isFinite(mins[row])) {
                continue;
            }

            for (var column = 0; column < matrix.length; column++) {
                matrix[row][column] -= mins[row];
            }
        }
    }

    public static void reduceColumns(double[][] matrix, double[] mins) {
        for (var row = 0; row < matrix.length; row++) {
            for (var column = 0; column < matrix.length; column++) {
                if (Double.isFinite(mins[column])) {
                    matrix[row][column] -= mins[column];
                }
            }
        }
    }

    public static double reduce(double[][] matrix) {
        var rowMins = rowMins(matrix);
        reduceRows(matrix, rowMins);

        var columnMins = columnMins(matrix);
        reduceColumns(matrix, columnMins);

        return sumFinites(rowMins) + sumFinites(columnMins);
    }

    public double[] cellWithMaxPenalty() {
        var maxPenalty = Double.NEGATIVE_INFINITY;
        double[] cell = null;
        var size = matrix.length;

        for (var row = 0; row < size; row++) {
            for (var column = 0; column < size; column++) {
                if (matrix[row][column] != 0) {
                    continue;
                }

                var rowMin = Double.POSITIVE_INFINITY;
                var columnMin = Double.POSITIVE_INFINITY;

                for (var i = 0; i < size; i++) {
                    if (Double.isFinite(matrix[row][i]) && i != column) {
                        rowMin = Math.min(rowMin, matrix[row][i]);
                    }

                    if (Double.isFinite(matrix[i][column]) && i != row) {
                        columnMin = Math.min(columnMin, matrix[i][column]);
                    }
                }

                var penalty = rowMin + columnMin;

                if (maxPenalty < penalty) {
                    maxPenalty = penalty;
                    cell = new double[] {row, column, maxPenalty};
                }
            }
        }

        return cell;
    }
}

class Little {
    static int findNextStartCity(List<int[]> edges, int startCity) {
        for (var i = 0; i < edges.size(); i++) {
            if (edges.get(i)[1] == startCity) {
                return i;
            }
        }

        return -1;
    }

    static int findNextEndCity(List<int[]> edges, int endCity) {
        for (var i = 0; i < edges.size(); i++) {
            if (edges.get(i)[0] == endCity) {
                return i;
            }
        }

        return -1;
    }

    static List<int[]> getCloseEdges(List<int[]> route) {
        List<int[]> result = new ArrayList<>();
        List<int[]> edges = new ArrayList<>(route);

        while (!edges.isEmpty()) {
            var length = 1;
            var startCity = edges.get(0)[0];
            var endCity = edges.get(0)[1];
            edges.remove(0);

            var index = findNextStartCity(edges, startCity);

            while (index != -1) {
                length += 1;
                startCity = edges.get(index)[0];
                edges.remove(index);
                index = findNextStartCity(edges, startCity);
            }

            index = findNextEndCity(edges, endCity);

            while (index != -1) {
                length += 1;
                endCity = edges.get(index)[1];
                edges.remove(index);
                index = findNextEndCity(edges, endCity);
            }

            if (length >= 2) {
                result.add(new int[] {endCity, startCity});
            }
        }

        return result;
    }

    static List<Node> makeChildren(Node minNode) {
        var cell = minNode.cellWithMaxPenalty();
        var row = (int) cell[0];
        var column = (int) cell[1];
        var leftPenalty = cell[2];

        var leftMatrix = Node.cloneMatrix(minNode.matrix);
        leftMatrix[row][column] = Double.POSITIVE_INFINITY;
        Node.reduce(leftMatrix);
        var leftChild =
                new Node(leftMatrix, minNode.bound + leftPenalty, new ArrayList<>(minNode.route));

        var rightMatrix = Node.cloneMatrix(minNode.matrix);
        rightMatrix[column][row] = Double.POSITIVE_INFINITY;

        for (var i = 0; i < rightMatrix.length; i++) {
            rightMatrix[row][i] = Double.POSITIVE_INFINITY;
            rightMatrix[i][column] = Double.POSITIVE_INFINITY;
        }

        List<int[]> rightRoute = new ArrayList<>(minNode.route);
        rightRoute.add(new int[] {row, column});

        for (var edge : getCloseEdges(rightRoute)) {
            rightMatrix[edge[0]][edge[1]] = Double.POSITIVE_INFINITY;
        }

        var rightPenalty = Node.reduce(rightMatrix);
        var rightChild = new Node(rightMatrix, minNode.bound + rightPenalty, rightRoute);

        return List.of(leftChild, rightChild);
    }

    static Node little(double[][] matrix) {
        var rootMatrix = Node.cloneMatrix(matrix);
        var minBound = Node.reduce(rootMatrix);
        List<Node> priorityQueue =
                new ArrayList<>(List.of(new Node(rootMatrix, minBound, new ArrayList<>())));
        Node record = null;

        while (!priorityQueue.isEmpty()) {
            var minIndex = 0;

            for (var i = 0; i < priorityQueue.size(); i++) {
                if (priorityQueue.get(i).bound < priorityQueue.get(minIndex).bound) {
                    minIndex = i;
                }
            }

            var minNode = priorityQueue.remove(minIndex);

            if (record != null && record.bound <= minNode.bound) {
                break;
            }

            if (minNode.route.size() == matrix.length - 2) {
                for (var row = 0; row < matrix.length; row++) {
                    for (var column = 0; column < matrix.length; column++) {
                        if (Double.isFinite(minNode.matrix[row][column])) {
                            minNode.bound += minNode.matrix[row][column];
                            minNode.route.add(new int[] {row, column});
                        }
                    }
                }

                if (record == null || record.bound > minNode.bound) {
                    record = minNode;
                }

                continue;
            }

            priorityQueue.addAll(makeChildren(minNode));
        }

        return record;
    }
}
