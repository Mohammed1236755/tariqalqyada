import apiClient from "@/services/apiClient";


export async function fetchReport(model,params) {
    const response = await apiClient.get("/report/" + model, {
      params: params, // Use `params` for query strings
    });
    return {
        data: response.data.data.data,
    };
  }
