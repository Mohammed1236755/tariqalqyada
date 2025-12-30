import apiClient from "@/services/apiClient";

/**
 * Fetch data for a given model with query parameters.
 * @param {string} model - The model name (e.g., "users", "orders").
 * @param {Object} params - Query parameters (e.g., start_date, end_date, page).
 * @returns {Promise<Object>} - The fetched data.
 */
export async function fetchModel(model, params = {}) {
  try {
    const response = await apiClient.get(`/${model}`, {
      params, // Dynamically pass query parameters
    });

    return {
      data: response.data.data, // Adjust based on your API's response structure
      is_more_page: response.data.current_page < response.data.last_page, // Include pagination meta if available
      next_page: response.data.current_page + 1, // Include pagination meta if available
    };
  } catch (error) {
    console.error("Error fetching model:", error);
    throw error; // Re-throw the error for handling in the calling function
  }
}
