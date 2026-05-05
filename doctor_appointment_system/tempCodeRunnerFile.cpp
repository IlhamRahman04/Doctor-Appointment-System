#include <iostream>
#include <list>
#include <map>
#include <chrono>
#include <algorithm>
#include <numeric>
#include <limits> 

const int MAX_NODES = 9;
const int MAX_EDGES = 13;
const int DIJKSTRA_MAX_NODES = 6;

int char_to_index(char c) {
    return c - 'A';
}

char index_to_char(int i) {
    return static_cast<char>('A' + i);
}

int dijkstra_char_to_index(char c) {
    if (c == 'z') return 5;
    return c - 'a';
}

char dijkstr_index_to_char(int i) {
    if (i == 5) return 'z';
    return static_cast<char>('a' + i);
}

std::list<int> graph_bfs_dfs_adj_list[MAX_NODES];

std::list<std::pair<int, int> > graph_dijkstra_adj_list[DIJKSTRA_MAX_NODES];

void add_dijkstra_edge_to_list(char u_char, char v_char, int weight);

struct Edge {
    int weight;
    int u_idx, v_idx;

    bool operator<(const Edge& other) const {
        if (weight != other.weight) {
            return weight < other.weight;
        }
        int this_u_norm = std::min(u_idx, v_idx);
        int this_v_norm = std::max(u_idx, v_idx);
        int other_u_norm = std::min(other.u_idx, other.v_idx);
        int other_v_norm = std::max(other.u_idx, other.v_idx);

        if (this_u_norm != other_u_norm) {
            return this_u_norm < other_u_norm;
        }
        return this_v_norm < other_v_norm;
    }
};

Edge graph_kruskal_edges_raw_array[MAX_EDGES];
int kruskal_edge_count = 0;

void initialize_bfs_dfs_graph() {
    for (int i = 0; i < MAX_NODES; ++i) {
        graph_bfs_dfs_adj_list[i].clear();
    }

    graph_bfs_dfs_adj_list[char_to_index('A')].push_back(char_to_index('B'));
    graph_bfs_dfs_adj_list[char_to_index('A')].push_back(char_to_index('C'));
    graph_bfs_dfs_adj_list[char_to_index('A')].push_back(char_to_index('D'));
    graph_bfs_dfs_adj_list[char_to_index('B')].push_back(char_to_index('H'));
    graph_bfs_dfs_adj_list[char_to_index('C')].push_back(char_to_index('E'));
    graph_bfs_dfs_adj_list[char_to_index('C')].push_back(char_to_index('G'));
    graph_bfs_dfs_adj_list[char_to_index('D')].push_back(char_to_index('E'));
    graph_bfs_dfs_adj_list[char_to_index('E')].push_back(char_to_index('F'));
    graph_bfs_dfs_adj_list[char_to_index('F')].push_back(char_to_index('I'));
    graph_bfs_dfs_adj_list[char_to_index('H')].push_back(char_to_index('I'));

    for (int i = 0; i < MAX_NODES; ++i) {
        graph_bfs_dfs_adj_list[i].sort();
    }
}

void populate_kruskal_edges() {
    Edge temp_edges[] = {
        {3, char_to_index('A'), char_to_index('C')},
        {2, char_to_index('A'), char_to_index('D')},
        {4, char_to_index('A'), char_to_index('B')},
        {4, char_to_index('C'), char_to_index('D')},
        {12, char_to_index('C'), char_to_index('E')},
        {8, char_to_index('B'), char_to_index('E')},
        {6, char_to_index('D'), char_to_index('F')},
        {11, char_to_index('C'), char_to_index('F')},
        {10, char_to_index('E'), char_to_index('F')},
        {9, char_to_index('E'), char_to_index('G')},
        {2, char_to_index('F'), char_to_index('G')},
        {3, char_to_index('F'), char_to_index('H')},
        {2, char_to_index('G'), char_to_index('H')}
    };
    kruskal_edge_count = sizeof(temp_edges) / sizeof(temp_edges[0]);
    for (int i = 0; i < kruskal_edge_count; ++i) {
        graph_kruskal_edges_raw_array[i] = temp_edges[i];
    }
}

void initialize_dijkstra_graph() {
    for (int i = 0; i < DIJKSTRA_MAX_NODES; ++i) {
        graph_dijkstra_adj_list[i].clear();
    }

    add_dijkstra_edge_to_list('a', 'b', 4);
    add_dijkstra_edge_to_list('a', 'c', 2);
    add_dijkstra_edge_to_list('b', 'c', 1);
    add_dijkstra_edge_to_list('b', 'd', 5);
    add_dijkstra_edge_to_list('c', 'd', 8);
    add_dijkstra_edge_to_list('c', 'e', 10);
    add_dijkstra_edge_to_list('d', 'e', 2);
    add_dijkstra_edge_to_list('d', 'z', 6);
    add_dijkstra_edge_to_list('e', 'z', 5);

    struct PairCompare {
        bool operator()(const std::pair<int, int>& a, const std::pair<int, int>& b) const {
            return a.first < b.first;
        }
    };

    for (int i = 0; i < DIJKSTRA_MAX_NODES; ++i) {
        graph_dijkstra_adj_list[i].sort(PairCompare());
    }
}

void add_dijkstra_edge_to_list(char u_char, char v_char, int weight) {
    int u = dijkstra_char_to_index(u_char);
    int v = dijkstra_char_to_index(v_char);
    graph_dijkstra_adj_list[u].push_back(std::make_pair(v, weight));
    graph_dijkstra_adj_list[v].push_back(std::make_pair(u, weight));
}

template <typename Func, typename... Args>
double timer_function_graph_traversal(Func func, Args&&... args) {
    auto start_time = std::chrono::high_resolution_clock::now();
    func(std::forward<Args>(args)...);
    auto end_time = std::chrono::high_resolution_clock::now();
    std::chrono::duration<double, std::milli> execution_time = end_time - start_time;
    return execution_time.count();
}

void bfs(char* visited_order_array, int* visited_order_size, int start_node_idx, std::list<int> adj_list[MAX_NODES]) {
    bool visited[MAX_NODES] = {false};
    int queue_arr[MAX_NODES];
    int front = 0, rear = 0;

    queue_arr[rear++] = start_node_idx;
    visited[start_node_idx] = true;

    while (front < rear) {
        int current_node_idx = queue_arr[front++];
        visited_order_array[(*visited_order_size)++] = index_to_char(current_node_idx);

        for (int neighbor_idx : adj_list[current_node_idx]) {
            if (!visited[neighbor_idx]) {
                visited[neighbor_idx] = true;
                queue_arr[rear++] = neighbor_idx;
            }
        }
    }
}

void main_bfs() {
    std::cout << "--- Breadth-First Search (BFS) ---\n";
    char* bfs_result_array = new char[MAX_NODES];
    int bfs_result_size = 0;

    double bfs_time = timer_function_graph_traversal(bfs, bfs_result_array, &bfs_result_size, char_to_index('A'), graph_bfs_dfs_adj_list);

    std::cout << "Order of visited nodes: ";
    for (int i = 0; i < bfs_result_size; ++i) {
        std::cout << bfs_result_array[i] << " ";
    }
    std::cout << "\n";
    std::cout << "Execution time: " << bfs_time << " ms\n";
    std::cout << "\n";

    delete[] bfs_result_array;
}

struct DisjointSet {
    int parent[MAX_NODES];
    int rank[MAX_NODES];

    void make_set(int v) {
        parent[v] = v;
        rank[v] = 0;
    }

    int find_set(int v) {
        if (v == parent[v])
            return v;
        return parent[v] = find_set(parent[v]);
    }

    void unite_sets(int a, int b) {
        a = find_set(a);
        b = find_set(b);
        if (a != b) {
            if (rank[a] < rank[b])
                std::swap(a, b);
            parent[b] = a;
            if (rank[a] == rank[b])
                rank[a]++;
        }
    }
};

void kruskal(Edge* mst_edges_array, int* mst_edges_size, int* total_weight, Edge* edges_arr, int num_edges, int num_vertices) {
    std::sort(edges_arr, edges_arr + num_edges);

    DisjointSet ds;
    for (int i = 0; i < num_vertices; ++i) {
        ds.make_set(i);
    }

    *total_weight = 0;
    *mst_edges_size = 0;

    std::cout << "Edges considered:\n";
    for (int i = 0; i < num_edges; ++i) {
        const Edge& edge = edges_arr[i];
        int u_root = ds.find_set(edge.u_idx);
        int v_root = ds.find_set(edge.v_idx);

        if (u_root != v_root) {
            mst_edges_array[(*mst_edges_size)++] = edge;
            *total_weight += edge.weight;
            ds.unite_sets(edge.u_idx, edge.v_idx);
            std::cout << "  (" << index_to_char(edge.u_idx) << ", " << index_to_char(edge.v_idx) << ") - Added to MST\n";
        } else {
            std::cout << "  (" << index_to_char(edge.u_idx) << ", " << index_to_char(edge.v_idx) << ") - Skipped (forms a cycle)\n";
        }
    }
}

template <typename Func, typename... Args>
double timer_function_kruskal(Func func, Args&&... args) {
    auto start_time = std::chrono::high_resolution_clock::now();
    func(std::forward<Args>(args)...);
    auto end_time = std::chrono::high_resolution_clock::now();
    std::chrono::duration<double, std::milli> execution_time = end_time - start_time;
    return execution_time.count();
}

void dfs(char* visited_order_array, int* visited_order_size, int start_node_idx, std::list<int> adj_list[MAX_NODES]) {
    bool visited[MAX_NODES] = {false};
    int stack_arr[MAX_NODES];
    int top = 0;

    stack_arr[top++] = start_node_idx;

    while (top > 0) {
        int current_node_idx = stack_arr[--top];

        if (!visited[current_node_idx]) {
            visited[current_node_idx] = true;
            visited_order_array[(*visited_order_size)++] = index_to_char(current_node_idx);

            for (auto it = adj_list[current_node_idx].rbegin(); it != adj_list[current_node_idx].rend(); ++it) {
                int neighbor_idx = *it;
                if (!visited[neighbor_idx]) {
                    stack_arr[top++] = neighbor_idx;
                }
            }
        }
    }
}

void main_dfs() {
    std::cout << "--- Depth-First Search (DFS) ---\n";
    char* dfs_result_array = new char[MAX_NODES];
    int dfs_result_size = 0;

    double dfs_time = timer_function_graph_traversal(dfs, dfs_result_array, &dfs_result_size, char_to_index('A'), graph_bfs_dfs_adj_list);

    std::cout << "Order of visited nodes: ";
    for (int i = 0; i < dfs_result_size; ++i) {
        std::cout << dfs_result_array[i] << " ";
    }
    std::cout << "\n";
    std::cout << "Execution time: " << dfs_time << " ms\n";
    std::cout << "\n";

    delete[] dfs_result_array;
}

void main_kruskal() {
    std::cout << "--- Kruskal's Algorithm (MST) ---\n";
    
    populate_kruskal_edges();

    Edge* mst_edges_array = new Edge[MAX_EDGES];
    int mst_edges_size = 0;
    int total_weight = 0;

    double kruskal_time = timer_function_kruskal(kruskal, mst_edges_array, &mst_edges_size, &total_weight, graph_kruskal_edges_raw_array, kruskal_edge_count, MAX_NODES);
    
    std::cout << "Set of edges in the MST:\n";
    for (int i = 0; i < mst_edges_size; ++i) {
        const Edge& edge = mst_edges_array[i];
        std::cout << "  (" << index_to_char(edge.u_idx) << ", " << index_to_char(edge.v_idx) << ") [Weight: " << edge.weight << "]\n";
    }
    std::cout << "Total weight of the MST: " << total_weight << "\n";
    std::cout << "Execution time: " << kruskal_time << " ms\n";
    std::cout << "\n";

    delete[] mst_edges_array;
}

template <typename Func, typename... Args>
double timer_function_dijkstra(Func func, Args&&... args) {
    auto start_time = std::chrono::high_resolution_clock::now();
    func(std::forward<Args>(args)...);
    auto end_time = std::chrono::high_resolution_clock::now();
    std::chrono::duration<double, std::milli> execution_time = end_time - start_time;
    return execution_time.count();
}

void dijkstra_algorithm(
    char* shortest_path_array, int* path_size, int* total_cost,
    int start_node_idx, int end_node_idx,
    std::list<std::pair<int, int> > adj_list[DIJKSTRA_MAX_NODES]
) {
    int dist[DIJKSTRA_MAX_NODES];
    int prev[DIJKSTRA_MAX_NODES];
    bool visited[DIJKSTRA_MAX_NODES];

    for (int i = 0; i < DIJKSTRA_MAX_NODES; ++i) {
        dist[i] = std::numeric_limits<int>::max();
        prev[i] = -1;
        visited[i] = false;
    }

    dist[start_node_idx] = 0;

    int visited_order_arr[DIJKSTRA_MAX_NODES];
    int visited_order_count = 0;

    for (int count = 0; count < DIJKSTRA_MAX_NODES; ++count) {
        int u = -1;
        int min_dist = std::numeric_limits<int>::max();
        for (int v_idx = 0; v_idx < DIJKSTRA_MAX_NODES; ++v_idx) {
            if (!visited[v_idx] && dist[v_idx] < min_dist) {
                min_dist = dist[v_idx];
                u = v_idx;
            }
        }

        if (u == -1) break;

        visited[u] = true;
        visited_order_arr[visited_order_count++] = u;

        for (const auto& edge : adj_list[u]) {
            int v = edge.first;
            int weight = edge.second;
            if (!visited[v] && dist[u] != std::numeric_limits<int>::max() && dist[u] + weight < dist[v]) {
                dist[v] = dist[u] + weight;
                prev[v] = u;
            }
        }
    }

    std::list<int> path_list;
    int current = end_node_idx;
    while (current != -1 && dist[current] != std::numeric_limits<int>::max()) {
        path_list.push_front(current);
        current = prev[current];
    }

    *total_cost = dist[end_node_idx];
    *path_size = 0;
    for (int node_idx : path_list) {
        shortest_path_array[(*path_size)++] = dijkstr_index_to_char(node_idx);
    }

    std::cout << "Order of visited nodes for Dijkstra's: ";
    for (int i = 0; i < visited_order_count; ++i) {
        std::cout << dijkstr_index_to_char(visited_order_arr[i]) << " ";
    }
    std::cout << "\n";
}

void main_dijkstra() {
    std::cout << "--- Dijkstra's Algorithm ---\n";

    char* dijkstra_path_array = new char[DIJKSTRA_MAX_NODES];
    int dijkstra_path_size = 0;
    int dijkstra_total_cost = 0;

    double dijkstra_time = timer_function_dijkstra(dijkstra_algorithm, dijkstra_path_array, &dijkstra_path_size, &dijkstra_total_cost, dijkstra_char_to_index('a'), dijkstra_char_to_index('z'), graph_dijkstra_adj_list);

    std::cout << "Shortest path from A to Z: ";
    for (int i = 0; i < dijkstra_path_size; ++i) {
        std::cout << dijkstra_path_array[i];
        if (i < dijkstra_path_size - 1) {
            std::cout << " -> ";
        }
    }
    std::cout << "\n";
    std::cout << "Cost of the shortest path: " << dijkstra_total_cost << "\n";
    std::cout << "Execution time: " << dijkstra_time << " ms\n";
    std::cout << "\n";

    delete[] dijkstra_path_array;
}

int main() {
    initialize_bfs_dfs_graph();
    initialize_dijkstra_graph();
    main_bfs();
    main_dfs();
    main_kruskal();
    main_dijkstra();

    return 0;
}
