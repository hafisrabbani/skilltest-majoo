package mongo

import (
	"context"
	"time"

	"majoo-subscriber/config"

	mongoDriver "go.mongodb.org/mongo-driver/mongo"
	"go.mongodb.org/mongo-driver/mongo/options"
)

func Connect() (*mongoDriver.Client, error) {
	config.Load()

	ctx, cancel := context.WithTimeout(context.Background(), 10*time.Second)
	defer cancel()

	uri := config.Get("MONGO_URI", "mongodb://localhost:27017")

	return mongoDriver.Connect(
		ctx,
		options.Client().ApplyURI(uri),
	)
}
