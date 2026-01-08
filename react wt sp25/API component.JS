import React, { useState, useEffect } from 'react';
import { Button } from "@/components/ui/button"
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from "@/components/ui/card"
import { Skeleton } from "@/components/ui/skeleton"
import { Alert, AlertDescription, AlertTitle } from "@/components/ui/alert"
import { AlertCircle } from "lucide-react"

interface Data {
    userId: number;
    id: number;
    title: string;
    body: string;
}

const ReactGetAPI = () => {
    const [data, setData] = useState<Data | null>(null);
    const [loading, setLoading] = useState<boolean>(true);
    const [error, setError] = useState<Error | null>(null);

    useEffect(() => {
        const fetchData = async () => {
            try {
                // 1. Fetch data from the API
                const response = await fetch('https://jsonplaceholder.typicode.com/posts/1'); //  Replace with your API endpoint

                // 2. Check for a successful response (status code in the 200s)
                if (!response.ok) {
                    throw new Error(`Failed to fetch data. Status: ${response.status}`);
                }

                // 3. Parse the JSON response
                const jsonData = await response.json();

                // 4. Update the state with the fetched data
                setData(jsonData);

                // 5. Set loading to false, as the data has been loaded
                setLoading(false);

            } catch (error: any) {
                // 6. Handle errors during the fetch process
                setError(error);

                // 7. Set loading to false in case of an error as well
                setLoading(false);
            }
        };

        // 8. Call the fetchData function
        fetchData();
    }, []); // 9. The empty dependency array ensures this effect runs only once on component mount

    const refetchData = async () => {
        setLoading(true); // Set loading to true before re-fetching
        setError(null); // Clear any previous errors
        try {
            const response = await fetch('https://jsonplaceholder.typicode.com/posts/1'); // Same API
            if (!response.ok) {
                throw new Error(`Failed to fetch data. Status: ${response.status}`);
            }
            const jsonData = await response.json();
            setData(jsonData);
        } catch (error: any) {
            setError(error);
        } finally {
            setLoading(false); // Set loading to false after fetch (success or error)
        }
    };


    // 10. Render the UI based on the state
    return (
        <div className="min-h-screen bg-gradient-to-br from-gray-900 via-purple-900 to-black p-4 sm:p-8">
            <div className="max-w-3xl mx-auto space-y-6">
                <h1 className="text-3xl sm:text-4xl md:text-5xl font-bold text-center text-transparent bg-clip-text bg-gradient-to-r from-blue-400 to-purple-400">
                    Consuming GET API in React
                </h1>

                <div className="flex justify-center">
                    <Button
                        onClick={refetchData}
                        disabled={loading}
                        className="bg-gradient-to-r from-purple-500 to-blue-500 text-white px-6 py-3 rounded-full
                         hover:from-purple-600 hover:to-blue-600 transition-all duration-300 shadow-lg
                         disabled:opacity-50 disabled:cursor-not-allowed"
                    >
                        {loading ? 'Loading...' : 'Fetch/Refetch Data'}
                    </Button>
                </div>

                {/* 11. Show loading state */}
                {loading && (
                    <Card>
                        <CardHeader>
                            <CardTitle><Skeleton className="h-6 w-1/2 mx-auto" /></CardTitle>
                            <CardDescription><Skeleton className="h-4 w-3/4 mx-auto" /></CardDescription>
                        </CardHeader>
                        <CardContent>
                            <div className="space-y-4">
                                <Skeleton className="h-8 w-full" />
                                <Skeleton className="h-8 w-full" />
                                <Skeleton className="h-8 w-1/2" />
                            </div>
                        </CardContent>
                    </Card>
                )}

                {/* 12. Show error state */}
                {error && (
                    <Alert variant="destructive">
                        <AlertCircle className="h-4 w-4" />
                        <AlertTitle>Error</AlertTitle>
                        <AlertDescription>
                            {error.message}
                        </AlertDescription>
                    </Alert>
                )}

                {/* 13. Show data if available and no errors */}
                {!loading && !error && data && (
                    <Card className="bg-white/5 backdrop-blur-md border border-white/10 shadow-xl">
                        <CardHeader>
                            <CardTitle className="text-2xl font-semibold text-white">{data.title}</CardTitle>
                            <CardDescription className="text-gray-300">Post ID: {data.id}, User ID: {data.userId}</CardDescription>
                        </CardHeader>
                        <CardContent>
                            <p className="text-gray-200 leading-relaxed">
                                {data.body}
                            </p>
                        </CardContent>
                    </Card>
                )}
                {!loading && !error && !data && (
                    <Card className="bg-white/5 backdrop-blur-md border border-white/10 shadow-xl">
                        <CardContent>
                            <p className="text-gray-400 text-center py-8">
                                No data to display.  Click the button to fetch data from the API.
                            </p>
                        </CardContent>
                    </Card>
                )}
            </div>
        </div>
    );
};

export default ReactGetAPI;
