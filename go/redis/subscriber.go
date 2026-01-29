package redis

import (
	"context"
	"encoding/json"
	"log"
	"time"

	"majoo-subscriber/config"
	"majoo-subscriber/model"

	"github.com/redis/go-redis/v9"
	"go.mongodb.org/mongo-driver/mongo"
)

func Subscribe(mongoClient *mongo.Client) {
	config.Load()

	ctx := context.Background()

	redisAddr := config.Get("REDIS_ADDR", "localhost:6379")
	channel := config.Get("REDIS_CHANNEL", "user.created")
	dbName := config.Get("MONGO_DB", "activity_log")
	collectionName := config.Get("MONGO_COLLECTION", "activities")

	for {
		log.Println("Connecting to Redis...")

		rdb := redis.NewClient(&redis.Options{
			Addr: redisAddr,
		})

		pubsub := rdb.Subscribe(ctx, channel)

		if _, err := pubsub.Receive(ctx); err != nil {
			log.Println("Redis subscribe failed:", err)
			time.Sleep(5 * time.Second)
			continue
		}

		log.Println("Subscribed to channel:", channel)

		ch := pubsub.Channel()

		for msg := range ch {
			log.Println("Message received:", msg.Payload)
			var payload map[string]any
			if err := json.Unmarshal([]byte(msg.Payload), &payload); err != nil {
				log.Println("JSON parse error:", err)
				continue
			}

			userIDRaw, ok := payload["user_id"]
			if !ok {
				log.Println("payload missing user_id")
				continue
			}

			userID, ok := userIDRaw.(float64)
			if !ok {
				log.Println("invalid user_id type:", userIDRaw)
				continue
			}

			logData := model.ActivityLog{
				UserID:    int(userID),
				Action:    "USER_CREATED",
				Payload:   payload,
				CreatedAt: time.Now(),
			}

			collection := mongoClient.
				Database(dbName).
				Collection(collectionName)

			if _, err := collection.InsertOne(ctx, logData); err != nil {
				log.Println("Mongo insert error:", err)
			}
		}

		log.Println("Redis disconnected, retrying...")
		time.Sleep(5 * time.Second)
	}
}
